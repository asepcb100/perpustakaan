<?php
$p='routes/web.php';
$s=file_get_contents($p);
$old = "    Route::resource('modules/loans', LoanController::class)->names('loans');";
$new = "    Route::resource('modules/loans', LoanController::class)->names('loans');
    Route::post('/modules/loans/{loan}/items', [LoanController::class, 'storeItem'])->name('loans.items.store');
    Route::delete('/modules/loans/{loan}/items/{loanItem}', [LoanController::class, 'destroyItem'])->name('loans.items.destroy');";
if (strpos($s, "loans.items.store") === false) {
    $s=str_replace($old,$new,$s);
    file_put_contents($p,$s);
    echo "ok\n";
} else { echo "already\n"; }
?>
