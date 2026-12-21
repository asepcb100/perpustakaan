<?php

use App\Enums\LoanStatus;
use App\Http\Controllers\ActivityLogController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BookCopyController;
use App\Http\Controllers\BookImportController;
use App\Http\Controllers\BookMovementController;
use App\Http\Controllers\BookReceiptController;
use App\Http\Controllers\BookReceiptItemController;
use App\Http\Controllers\BookWriteOffController;
use App\Http\Controllers\BookWriteOffItemController;
use App\Http\Controllers\BookWriteOffItemEntryController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\FineController;
use App\Http\Controllers\FundingSourceController;
use App\Http\Controllers\HolidayController;
use App\Http\Controllers\ImportLogController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\LibraryHourController;
use App\Http\Controllers\LibrarySettingController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\LoanItemController;
use App\Http\Controllers\LoanReturnController;
use App\Http\Controllers\MemberApprovalController;
use App\Http\Controllers\MemberBookController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MemberDashboardController;
use App\Http\Controllers\MemberPendingController;
use App\Http\Controllers\MemberProfileController;
use App\Http\Controllers\MemberSanctionController;
use App\Http\Controllers\MemberTypeController;
use App\Http\Controllers\ProcurementRequestController;
use App\Http\Controllers\ProcurementRequestItemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\ReadingHistoryController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\SchoolProfileController;
use App\Http\Controllers\SchoolStructureController;
use App\Http\Controllers\ShelfController;
use App\Http\Controllers\StocktakeController;
use App\Http\Controllers\StocktakeItemController;
use App\Http\Controllers\StocktakeItemEntryController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VisitController;
use App\Models\ActivityLog;
use App\Models\Book;
use App\Models\BookCopy;
use App\Models\BookMovement;
use App\Models\BookReceipt;
use App\Models\BookReceiptItem;
use App\Models\BookWriteOff;
use App\Models\BookWriteOffItem;
use App\Models\Category;
use App\Models\Fine;
use App\Models\FundingSource;
use App\Models\Holiday;
use App\Models\ImportLog;
use App\Models\LibraryHour;
use App\Models\LibrarySetting;
use App\Models\Loan;
use App\Models\LoanItem;
use App\Models\Member;
use App\Models\MemberSanction;
use App\Models\MemberType;
use App\Models\ProcurementRequest;
use App\Models\ProcurementRequestItem;
use App\Models\ReadingHistory;
use App\Models\Reservation;
use App\Models\SchoolProfile;
use App\Models\SchoolStructure;
use App\Models\Shelf;
use App\Models\SiteVisit;
use App\Models\Stocktake;
use App\Models\StocktakeItem;
use App\Models\User;
use App\Models\Visit;
use App\Support\ModuleMenu;
use Illuminate\Support\Facades\Route;

Route::get('/', [LandingPageController::class, 'index'])->name('home');
Route::get('/beranda', [LandingPageController::class, 'index'])->name('landing-page.index');
Route::get('/katalog', [LandingPageController::class, 'catalog'])->name('landing-page.catalog');
Route::get('/katalog/{id}/baca', [LandingPageController::class, 'read'])->name('landing-page.read');
Route::get('/katalog/{id}', [LandingPageController::class, 'show'])->name('landing-page.show');
Route::get('/profil', [LandingPageController::class, 'profile'])->name('landing-page.profile');

Route::middleware('auth:member')->prefix('member')->name('member.')->group(function () {
    Route::get('/menunggu-persetujuan', [MemberPendingController::class, 'index'])->name('pending');
});

Route::middleware(['auth:member', 'member.active'])->prefix('member')->name('member.')->group(function () {
    Route::get('/', [MemberDashboardController::class, 'index'])->name('dashboard');
    Route::get('/buku', [MemberBookController::class, 'index'])->name('books.index');
    Route::get('/buku/{book}/baca', [MemberBookController::class, 'read'])->name('books.read');
    Route::get('/buku/{book}', [MemberBookController::class, 'show'])->name('books.show');
    Route::post('/buku/{book}/baca', [ReadingHistoryController::class, 'start'])->name('books.start');
    Route::get('/riwayat', [ReadingHistoryController::class, 'index'])->name('history.index');
    Route::get('/profil', [MemberProfileController::class, 'show'])->name('profile.show');
    Route::put('/profil', [MemberProfileController::class, 'update'])->name('profile.update');
    Route::post('/profil/kata-sandi', [MemberProfileController::class, 'password'])->name('profile.password');
});

Route::get('/dashboard', function () {
    $stats = ModuleMenu::stats();
    $menuGroups = ModuleMenu::groups();
    $activeModule = 'dashboard';

    $today = now()->toDateString();
    $visitToday = Visit::whereDate('visit_date', $today)->count();
    $visitMonth = Visit::whereMonth('visit_date', now()->month)->whereYear('visit_date', now()->year)->count();
    $activeLoans = LoanItem::whereIn('status', [LoanStatus::Dipinjam, LoanStatus::Terlambat])->count();
    $returnedToday = LoanItem::whereDate('returned_at', $today)->count();
    $overdueLoans = LoanItem::whereIn('status', [LoanStatus::Dipinjam, LoanStatus::Terlambat])
        ->whereDate('due_date', '<', $today)
        ->count();

    $dueSoonLoans = LoanItem::query()
        ->with(['loan.member', 'bookCopy.book'])
        ->whereIn('status', [LoanStatus::Dipinjam, LoanStatus::Terlambat])
        ->whereNotNull('due_date')
        ->orderBy('due_date')
        ->limit(10)
        ->get();

    $recentProcurements = ProcurementRequest::query()
        ->with('requester')
        ->withCount('items')
        ->latest()
        ->limit(8)
        ->get();

    $recentVisits = Visit::query()
        ->with('member')
        ->latest('visited_at')
        ->limit(8)
        ->get();

    $recentReturns = LoanItem::query()
        ->with(['loan.member', 'bookCopy.book', 'returnedBy'])
        ->whereNotNull('returned_at')
        ->latest('returned_at')
        ->limit(8)
        ->get();

    $pendingMembers = Member::query()->where('status', Member::STATUS_PENDING)->count();
    $activeMembers = Member::query()->where('status', Member::STATUS_ACTIVE)->count();
    $onlineReadsToday = ReadingHistory::query()->whereDate('last_read_at', $today)->count();
    $memberLoginsToday = Member::query()->whereDate('last_login_at', $today)->count();

    $siteVisitsToday = SiteVisit::query()->whereDate('visited_at', $today)->count();
    $siteVisitorsToday = SiteVisit::query()
        ->whereDate('visited_at', $today)
        ->distinct()
        ->count('session_id');
    $siteVisits7Days = SiteVisit::query()
        ->whereBetween('visited_at', [now()->subDays(6)->startOfDay(), now()->endOfDay()])
        ->count();

    return view('dashboard', compact(
        'stats',
        'menuGroups',
        'activeModule',
        'visitToday',
        'visitMonth',
        'activeLoans',
        'returnedToday',
        'overdueLoans',
        'dueSoonLoans',
        'recentProcurements',
        'recentVisits',
        'recentReturns',
        'pendingMembers',
        'activeMembers',
        'onlineReadsToday',
        'memberLoginsToday',
        'siteVisitsToday',
        'siteVisitorsToday',
        'siteVisits7Days',
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/modules/member-approvals', [MemberApprovalController::class, 'index'])->name('member-approvals.index');
    Route::post('/modules/member-approvals/{member}/approve', [MemberApprovalController::class, 'approve'])->name('member-approvals.approve');
    Route::post('/modules/member-approvals/{member}/reject', [MemberApprovalController::class, 'reject'])->name('member-approvals.reject');

    Route::get('/modules/school-profiles', [SchoolProfileController::class, 'index'])->name('school-profiles.index');
    Route::get('/modules/school-profiles/{schoolProfile}/edit', [SchoolProfileController::class, 'edit'])->name('school-profiles.edit');
    Route::put('/modules/school-profiles/{schoolProfile}', [SchoolProfileController::class, 'update'])->name('school-profiles.update');

    Route::get('/modules/school-structures', [SchoolStructureController::class, 'index'])->name('school-structures.index');
    Route::get('/modules/school-structures/create', [SchoolStructureController::class, 'create'])->name('school-structures.create');
    Route::post('/modules/school-structures', [SchoolStructureController::class, 'store'])->name('school-structures.store');
    Route::get('/modules/school-structures/{schoolStructure}/edit', [SchoolStructureController::class, 'edit'])->name('school-structures.edit');
    Route::put('/modules/school-structures/{schoolStructure}', [SchoolStructureController::class, 'update'])->name('school-structures.update');
    Route::delete('/modules/school-structures/{schoolStructure}', [SchoolStructureController::class, 'destroy'])->name('school-structures.destroy');

    Route::get('/modules/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/modules/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/modules/users', [UserController::class, 'store'])->name('users.store');
    Route::get('/modules/users/{user}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/modules/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/modules/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');

    Route::get('/modules/member-types', [MemberTypeController::class, 'index'])->name('member-types.index');
    Route::get('/modules/member-types/create', [MemberTypeController::class, 'create'])->name('member-types.create');
    Route::post('/modules/member-types', [MemberTypeController::class, 'store'])->name('member-types.store');
    Route::get('/modules/member-types/{memberType}/edit', [MemberTypeController::class, 'edit'])->name('member-types.edit');
    Route::put('/modules/member-types/{memberType}', [MemberTypeController::class, 'update'])->name('member-types.update');
    Route::delete('/modules/member-types/{memberType}', [MemberTypeController::class, 'destroy'])->name('member-types.destroy');

    Route::get('/modules/members', [MemberController::class, 'index'])->name('members.index');
    Route::get('/modules/members/create', [MemberController::class, 'create'])->name('members.create');
    Route::post('/modules/members', [MemberController::class, 'store'])->name('members.store');
    Route::get('/modules/members/{member}/edit', [MemberController::class, 'edit'])->name('members.edit');
    Route::put('/modules/members/{member}', [MemberController::class, 'update'])->name('members.update');
    Route::delete('/modules/members/{member}', [MemberController::class, 'destroy'])->name('members.destroy');
    Route::post('/modules/members/{member}/restore', [MemberController::class, 'restore'])->name('members.restore');
    Route::get('/modules/members/{member}', [MemberController::class, 'show'])->name('members.show');
    Route::get('/modules/members/{member}/history', [MemberController::class, 'history'])->name('members.history');

    Route::get('/modules/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/modules/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/modules/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::get('/modules/categories/{category}/edit', [CategoryController::class, 'edit'])->name('categories.edit');
    Route::put('/modules/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/modules/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/modules/shelves', [ShelfController::class, 'index'])->name('shelves.index');
    Route::get('/modules/shelves/create', [ShelfController::class, 'create'])->name('shelves.create');
    Route::post('/modules/shelves', [ShelfController::class, 'store'])->name('shelves.store');
    Route::get('/modules/shelves/{shelf}/edit', [ShelfController::class, 'edit'])->name('shelves.edit');
    Route::put('/modules/shelves/{shelf}', [ShelfController::class, 'update'])->name('shelves.update');
    Route::delete('/modules/shelves/{shelf}', [ShelfController::class, 'destroy'])->name('shelves.destroy');

    Route::get('/modules/publishers', [PublisherController::class, 'index'])->name('publishers.index');
    Route::get('/modules/publishers/create', [PublisherController::class, 'create'])->name('publishers.create');
    Route::post('/modules/publishers/quick', [PublisherController::class, 'quickStore'])->name('publishers.quick-store');
    Route::get('/modules/publishers/{publisher}', [PublisherController::class, 'show'])->name('publishers.show');
    Route::post('/modules/publishers', [PublisherController::class, 'store'])->name('publishers.store');
    Route::get('/modules/publishers/{publisher}/edit', [PublisherController::class, 'edit'])->name('publishers.edit');
    Route::put('/modules/publishers/{publisher}', [PublisherController::class, 'update'])->name('publishers.update');
    Route::delete('/modules/publishers/{publisher}', [PublisherController::class, 'destroy'])->name('publishers.destroy');

    Route::get('/modules/books', [BookController::class, 'index'])->name('books.index');
    Route::get('/modules/books/create', [BookController::class, 'create'])->name('books.create');
    Route::get('/modules/books/import', [BookImportController::class, 'create'])->name('books.import.create');
    Route::get('/modules/books/import/template', [BookImportController::class, 'template'])->name('books.import.template');
    Route::post('/modules/books/import/preview', [BookImportController::class, 'preview'])->name('books.import.preview');
    Route::get('/modules/books/import/preview-data', [BookImportController::class, 'previewData'])->name('books.import.preview-data');
    Route::post('/modules/books/import/cancel', [BookImportController::class, 'cancel'])->name('books.import.cancel');
    Route::post('/modules/books/import', [BookImportController::class, 'store'])->name('books.import.store');
    Route::get('/modules/books/{book}', [BookController::class, 'show'])->name('books.show');
    Route::post('/modules/books/{book}/copies/bulk', [BookController::class, 'storeCopies'])->name('books.copies.bulk-store');
    Route::delete('/modules/books/{book}/copies/bulk', [BookController::class, 'destroyCopies'])->name('books.copies.bulk-destroy');
    Route::post('/modules/books', [BookController::class, 'store'])->name('books.store');
    Route::delete('/modules/books/bulk-destroy', [BookController::class, 'bulkDestroy'])->name('books.bulk-destroy');
    Route::get('/modules/books/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
    Route::put('/modules/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/modules/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');

    Route::get('/modules/book-copies', [BookCopyController::class, 'index'])->name('book-copies.index');
    Route::get('/modules/book-copies/create', [BookCopyController::class, 'create'])->name('book-copies.create');
    Route::post('/modules/book-copies', [BookCopyController::class, 'store'])->name('book-copies.store');
    Route::get('/modules/book-copies/{bookCopy}/edit', [BookCopyController::class, 'edit'])->name('book-copies.edit');
    Route::put('/modules/book-copies/{bookCopy}', [BookCopyController::class, 'update'])->name('book-copies.update');
    Route::delete('/modules/book-copies/{bookCopy}', [BookCopyController::class, 'destroy'])->name('book-copies.destroy');

    Route::get('/modules/procurement-requests', [ProcurementRequestController::class, 'index'])->name('procurement-requests.index');
    Route::get('/modules/procurement-requests/create', [ProcurementRequestController::class, 'create'])->name('procurement-requests.create');
    Route::get('/modules/procurement-requests/{procurementRequest}', [ProcurementRequestController::class, 'show'])->name('procurement-requests.show');
    Route::get('/modules/procurement-requests/{procurementRequest}/print', [ProcurementRequestController::class, 'print'])->name('procurement-requests.print');
    Route::get('/modules/procurement-requests/{procurementRequest}/print/document', [ProcurementRequestController::class, 'printDocument'])->name('procurement-requests.print-document');
    Route::post('/modules/procurement-requests', [ProcurementRequestController::class, 'store'])->name('procurement-requests.store');
    Route::get('/modules/procurement-requests/{procurementRequest}/edit', [ProcurementRequestController::class, 'edit'])->name('procurement-requests.edit');
    Route::put('/modules/procurement-requests/{procurementRequest}', [ProcurementRequestController::class, 'update'])->name('procurement-requests.update');
    Route::delete('/modules/procurement-requests/{procurementRequest}', [ProcurementRequestController::class, 'destroy'])->name('procurement-requests.destroy');

    Route::get('/modules/procurement-request-items', [ProcurementRequestItemController::class, 'index'])->name('procurement-request-items.index');
    Route::get('/modules/procurement-request-items/create', [ProcurementRequestItemController::class, 'create'])->name('procurement-request-items.create');
    Route::get('/modules/procurement-request-items/{procurementRequestItem}', [ProcurementRequestItemController::class, 'show'])->name('procurement-request-items.show');
    Route::post('/modules/procurement-request-items', [ProcurementRequestItemController::class, 'store'])->name('procurement-request-items.store');
    Route::get('/modules/procurement-request-items/{procurementRequestItem}/edit', [ProcurementRequestItemController::class, 'edit'])->name('procurement-request-items.edit');
    Route::put('/modules/procurement-request-items/{procurementRequestItem}', [ProcurementRequestItemController::class, 'update'])->name('procurement-request-items.update');
    Route::delete('/modules/procurement-request-items/{procurementRequestItem}', [ProcurementRequestItemController::class, 'destroy'])->name('procurement-request-items.destroy');

    Route::get('/modules/book-receipts', [BookReceiptController::class, 'index'])->name('book-receipts.index');
    Route::get('/modules/book-receipts/create', [BookReceiptController::class, 'create'])->name('book-receipts.create');
    Route::get('/modules/book-receipts/{bookReceipt}', [BookReceiptController::class, 'show'])->name('book-receipts.show');
    Route::post('/modules/book-receipts', [BookReceiptController::class, 'store'])->name('book-receipts.store');
    Route::get('/modules/book-receipts/{bookReceipt}/edit', [BookReceiptController::class, 'edit'])->name('book-receipts.edit');
    Route::put('/modules/book-receipts/{bookReceipt}', [BookReceiptController::class, 'update'])->name('book-receipts.update');
    Route::delete('/modules/book-receipts/{bookReceipt}', [BookReceiptController::class, 'destroy'])->name('book-receipts.destroy');

    Route::get('/modules/book-receipt-items', [BookReceiptItemController::class, 'index'])->name('book-receipt-items.index');
    Route::get('/modules/book-receipt-items/create', [BookReceiptItemController::class, 'create'])->name('book-receipt-items.create');
    Route::get('/modules/book-receipt-items/{bookReceiptItem}', [BookReceiptItemController::class, 'show'])->name('book-receipt-items.show');
    Route::post('/modules/book-receipt-items', [BookReceiptItemController::class, 'store'])->name('book-receipt-items.store');
    Route::get('/modules/book-receipt-items/{bookReceiptItem}/edit', [BookReceiptItemController::class, 'edit'])->name('book-receipt-items.edit');
    Route::put('/modules/book-receipt-items/{bookReceiptItem}', [BookReceiptItemController::class, 'update'])->name('book-receipt-items.update');
    Route::delete('/modules/book-receipt-items/{bookReceiptItem}', [BookReceiptItemController::class, 'destroy'])->name('book-receipt-items.destroy');

    Route::get('/modules/stocktakes', [StocktakeController::class, 'index'])->name('stocktakes.index');
    Route::get('/modules/stocktakes/create', [StocktakeController::class, 'create'])->name('stocktakes.create');
    Route::get('/modules/stocktakes/{stocktake}', [StocktakeController::class, 'show'])->name('stocktakes.show');
    Route::post('/modules/stocktakes', [StocktakeController::class, 'store'])->name('stocktakes.store');
    Route::get('/modules/stocktakes/{stocktake}/edit', [StocktakeController::class, 'edit'])->name('stocktakes.edit');
    Route::put('/modules/stocktakes/{stocktake}', [StocktakeController::class, 'update'])->name('stocktakes.update');
    Route::delete('/modules/stocktakes/{stocktake}', [StocktakeController::class, 'destroy'])->name('stocktakes.destroy');
    Route::post('/modules/stocktakes/{stocktake}/items', [StocktakeItemController::class, 'store'])->name('stocktakes.items.store');
    Route::post('/modules/stocktakes/{stocktake}/items/load-shelf', [StocktakeItemController::class, 'loadShelf'])->name('stocktakes.items.load-shelf');
    Route::put('/modules/stocktakes/{stocktake}/items/{stocktakeItem}', [StocktakeItemController::class, 'update'])->name('stocktakes.items.update');
    Route::delete('/modules/stocktakes/{stocktake}/items/{stocktakeItem}', [StocktakeItemController::class, 'destroy'])->name('stocktakes.items.destroy');

    Route::get('/modules/stocktake-items', [StocktakeItemEntryController::class, 'index'])->name('stocktake-items.index');
    Route::get('/modules/stocktake-items/create', [StocktakeItemEntryController::class, 'create'])->name('stocktake-items.create');
    Route::get('/modules/stocktake-items/{stocktakeItem}', [StocktakeItemEntryController::class, 'show'])->name('stocktake-items.show');
    Route::post('/modules/stocktake-items', [StocktakeItemEntryController::class, 'store'])->name('stocktake-items.store');
    Route::get('/modules/stocktake-items/{stocktakeItem}/edit', [StocktakeItemEntryController::class, 'edit'])->name('stocktake-items.edit');
    Route::put('/modules/stocktake-items/{stocktakeItem}', [StocktakeItemEntryController::class, 'update'])->name('stocktake-items.update');
    Route::delete('/modules/stocktake-items/{stocktakeItem}', [StocktakeItemEntryController::class, 'destroy'])->name('stocktake-items.destroy');

    Route::get('/modules/book-write-offs', [BookWriteOffController::class, 'index'])->name('book-write-offs.index');
    Route::get('/modules/book-write-offs/create', [BookWriteOffController::class, 'create'])->name('book-write-offs.create');
    Route::get('/modules/book-write-offs/{bookWriteOff}', [BookWriteOffController::class, 'show'])->name('book-write-offs.show');
    Route::post('/modules/book-write-offs', [BookWriteOffController::class, 'store'])->name('book-write-offs.store');
    Route::get('/modules/book-write-offs/{bookWriteOff}/edit', [BookWriteOffController::class, 'edit'])->name('book-write-offs.edit');
    Route::put('/modules/book-write-offs/{bookWriteOff}', [BookWriteOffController::class, 'update'])->name('book-write-offs.update');
    Route::delete('/modules/book-write-offs/{bookWriteOff}', [BookWriteOffController::class, 'destroy'])->name('book-write-offs.destroy');
    Route::post('/modules/book-write-offs/{bookWriteOff}/items', [BookWriteOffItemController::class, 'store'])->name('book-write-offs.items.store');
    Route::put('/modules/book-write-offs/{bookWriteOff}/items/{bookWriteOffItem}', [BookWriteOffItemController::class, 'update'])->name('book-write-offs.items.update');
    Route::delete('/modules/book-write-offs/{bookWriteOff}/items/{bookWriteOffItem}', [BookWriteOffItemController::class, 'destroy'])->name('book-write-offs.items.destroy');

    Route::get('/modules/book-write-off-items', [BookWriteOffItemEntryController::class, 'index'])->name('book-write-off-items.index');
    Route::get('/modules/book-write-off-items/create', [BookWriteOffItemEntryController::class, 'create'])->name('book-write-off-items.create');
    Route::get('/modules/book-write-off-items/{bookWriteOffItem}', [BookWriteOffItemEntryController::class, 'show'])->name('book-write-off-items.show');
    Route::post('/modules/book-write-off-items', [BookWriteOffItemEntryController::class, 'store'])->name('book-write-off-items.store');
    Route::get('/modules/book-write-off-items/{bookWriteOffItem}/edit', [BookWriteOffItemEntryController::class, 'edit'])->name('book-write-off-items.edit');
    Route::put('/modules/book-write-off-items/{bookWriteOffItem}', [BookWriteOffItemEntryController::class, 'update'])->name('book-write-off-items.update');
    Route::delete('/modules/book-write-off-items/{bookWriteOffItem}', [BookWriteOffItemEntryController::class, 'destroy'])->name('book-write-off-items.destroy');

    Route::get('/modules/book-movements', [BookMovementController::class, 'index'])->name('book-movements.index');
    Route::get('/modules/book-movements/{bookMovement}', [BookMovementController::class, 'show'])->name('book-movements.show');

    Route::get('/modules/funding-sources', [FundingSourceController::class, 'index'])->name('funding-sources.index');
    Route::get('/modules/funding-sources/create', [FundingSourceController::class, 'create'])->name('funding-sources.create');
    Route::get('/modules/funding-sources/{fundingSource}', [FundingSourceController::class, 'show'])->name('funding-sources.show');
    Route::post('/modules/funding-sources', [FundingSourceController::class, 'store'])->name('funding-sources.store');
    Route::get('/modules/funding-sources/{fundingSource}/edit', [FundingSourceController::class, 'edit'])->name('funding-sources.edit');
    Route::put('/modules/funding-sources/{fundingSource}', [FundingSourceController::class, 'update'])->name('funding-sources.update');
    Route::delete('/modules/funding-sources/{fundingSource}', [FundingSourceController::class, 'destroy'])->name('funding-sources.destroy');

    Route::get('/modules/member-sanctions', [MemberSanctionController::class, 'index'])->name('member-sanctions.index');
    Route::get('/modules/member-sanctions/create', [MemberSanctionController::class, 'create'])->name('member-sanctions.create');
    Route::post('/modules/member-sanctions', [MemberSanctionController::class, 'store'])->name('member-sanctions.store');
    Route::get('/modules/member-sanctions/{memberSanction}/edit', [MemberSanctionController::class, 'edit'])->name('member-sanctions.edit');
    Route::put('/modules/member-sanctions/{memberSanction}', [MemberSanctionController::class, 'update'])->name('member-sanctions.update');
    Route::delete('/modules/member-sanctions/{memberSanction}', [MemberSanctionController::class, 'destroy'])->name('member-sanctions.destroy');

    Route::get('/modules/holidays', [HolidayController::class, 'index'])->name('holidays.index');
    Route::get('/modules/library-hours', [LibraryHourController::class, 'index'])->name('library-hours.index');
    Route::get('/modules/library-settings', [LibrarySettingController::class, 'index'])->name('library-settings.index');
    Route::get('/modules/import-logs', [ImportLogController::class, 'index'])->name('import-logs.index');
    Route::get('/modules/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');

    Route::get('/modules/holidays/create', [HolidayController::class, 'create'])->name('holidays.create');
    Route::post('/modules/holidays', [HolidayController::class, 'store'])->name('holidays.store');
    Route::get('/modules/holidays/{holiday}/edit', [HolidayController::class, 'edit'])->name('holidays.edit');
    Route::put('/modules/holidays/{holiday}', [HolidayController::class, 'update'])->name('holidays.update');
    Route::delete('/modules/holidays/{holiday}', [HolidayController::class, 'destroy'])->name('holidays.destroy');

    Route::get('/modules/library-hours/create', [LibraryHourController::class, 'create'])->name('library-hours.create');
    Route::post('/modules/library-hours', [LibraryHourController::class, 'store'])->name('library-hours.store');
    Route::get('/modules/library-hours/{libraryHour}/edit', [LibraryHourController::class, 'edit'])->name('library-hours.edit');
    Route::put('/modules/library-hours/{libraryHour}', [LibraryHourController::class, 'update'])->name('library-hours.update');
    Route::delete('/modules/library-hours/{libraryHour}', [LibraryHourController::class, 'destroy'])->name('library-hours.destroy');

    Route::get('/modules/library-settings/create', [LibrarySettingController::class, 'create'])->name('library-settings.create');
    Route::post('/modules/library-settings', [LibrarySettingController::class, 'store'])->name('library-settings.store');
    Route::get('/modules/library-settings/{librarySetting}/edit', [LibrarySettingController::class, 'edit'])->name('library-settings.edit');
    Route::put('/modules/library-settings/{librarySetting}', [LibrarySettingController::class, 'update'])->name('library-settings.update');
    Route::delete('/modules/library-settings/{librarySetting}', [LibrarySettingController::class, 'destroy'])->name('library-settings.destroy');

    Route::resource('modules/loans', LoanController::class)->names('loans');
    Route::post('/modules/loans/{loan}/items', [LoanController::class, 'storeItem'])->name('loans.items.store');
    Route::post('/modules/loans/{loan}/return-items', [LoanController::class, 'returnItems'])->name('loans.items.return');
    Route::delete('/modules/loans/{loan}/items/{loanItem}', [LoanController::class, 'destroyItem'])->name('loans.items.destroy');
    Route::get('/modules/loan-returns', [LoanReturnController::class, 'index'])->name('loan-returns.index');
    Route::post('/modules/loan-returns', [LoanReturnController::class, 'store'])->name('loan-returns.store');
    Route::get('/modules/loan-items', [LoanItemController::class, 'index'])->name('loan-items.index');
    Route::get('/modules/fines', [FineController::class, 'index'])->name('fines.index');
    Route::get('/modules/reservations', [ReservationController::class, 'index'])->name('reservations.index');
    Route::get('/modules/visits', [VisitController::class, 'index'])->name('visits.index');
    Route::get('/modules/visits/create', [VisitController::class, 'create'])->name('visits.create');
    Route::post('/modules/visits', [VisitController::class, 'store'])->name('visits.store');
    Route::get('/modules/visits/{visit}/edit', [VisitController::class, 'edit'])->name('visits.edit');
    Route::put('/modules/visits/{visit}', [VisitController::class, 'update'])->name('visits.update');

    Route::get('/modules/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/modules/{module}', function (string $module) {
        $modules = [
            'school-profiles' => ['label' => 'Profil Sekolah', 'model' => SchoolProfile::class],
            'school-structures' => ['label' => 'Struktur Pengelola', 'model' => SchoolStructure::class],
            'users' => ['label' => 'Pengguna', 'model' => User::class],
            'member-types' => ['label' => 'Jenis Anggota', 'model' => MemberType::class],
            'members' => ['label' => 'Anggota', 'model' => Member::class],
            'member-sanctions' => ['label' => 'Sanksi Anggota', 'model' => MemberSanction::class],
            'categories' => ['label' => 'Kategori', 'model' => Category::class],
            'shelves' => ['label' => 'Rak', 'model' => Shelf::class],
            'funding-sources' => ['label' => 'Sumber Dana', 'model' => FundingSource::class],
            'books' => ['label' => 'Buku', 'model' => Book::class],
            'book-copies' => ['label' => 'Eksemplar Buku', 'model' => BookCopy::class],
            'loans' => ['label' => 'Peminjaman', 'model' => Loan::class],
            'loan-items' => ['label' => 'Detail Peminjaman', 'model' => LoanItem::class],
            'fines' => ['label' => 'Denda', 'model' => Fine::class],
            'reservations' => ['label' => 'Reservasi', 'model' => Reservation::class],
            'visits' => ['label' => 'Kunjungan', 'model' => Visit::class],
            'procurement-requests' => ['label' => 'Permintaan Pengadaan', 'model' => ProcurementRequest::class],
            'procurement-request-items' => ['label' => 'Item Pengadaan', 'model' => ProcurementRequestItem::class],
            'book-receipts' => ['label' => 'Penerimaan Buku', 'model' => BookReceipt::class],
            'book-receipt-items' => ['label' => 'Item Penerimaan', 'model' => BookReceiptItem::class],
            'stocktakes' => ['label' => 'Stok Opname', 'model' => Stocktake::class],
            'stocktake-items' => ['label' => 'Item Stok Opname', 'model' => StocktakeItem::class],
            'book-write-offs' => ['label' => 'Penghapusan Buku', 'model' => BookWriteOff::class],
            'book-write-off-items' => ['label' => 'Item Penghapusan', 'model' => BookWriteOffItem::class],
            'book-movements' => ['label' => 'Pergerakan Buku', 'model' => BookMovement::class],
            'holidays' => ['label' => 'Hari Libur', 'model' => Holiday::class],
            'library-hours' => ['label' => 'Jam Operasional', 'model' => LibraryHour::class],
            'library-settings' => ['label' => 'Pengaturan', 'model' => LibrarySetting::class],
            'import-logs' => ['label' => 'Log Impor', 'model' => ImportLog::class],
            'activity-logs' => ['label' => 'Log Aktivitas', 'model' => ActivityLog::class],
        ];

        abort_unless(isset($modules[$module]), 404);
        $config = $modules[$module];
        $modelClass = $config['model'];
        $query = $modelClass::query();
        $total = (clone $query)->count();
        $rows = $query->latest('id')->limit(20)->get();
        $columns = $rows->isNotEmpty()
            ? array_values(array_filter(array_keys($rows->first()->getAttributes()), fn ($c) => ! in_array($c, ['password', 'remember_token'])))
            : array_values(array_filter((new $modelClass)->getFillable(), fn ($c) => ! in_array($c, ['password', 'remember_token'])));

        return view('modules.show', [
            'label' => $config['label'],
            'modelName' => class_basename($modelClass),
            'modelClass' => $modelClass,
            'total' => $total,
            'rows' => $rows,
            'columns' => array_slice($columns, 0, 8),
            'menuGroups' => ModuleMenu::groups(),
            'currentModule' => $module,
        ]);
    })->name('modules.show');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
