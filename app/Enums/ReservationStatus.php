<?php

namespace App\Enums;
enum ReservationStatus: string { case Menunggu='menunggu'; case SiapDiambil='siap_diambil'; case Dipenuhi='dipenuhi'; case Kadaluarsa='kadaluarsa'; case Batal='batal'; }
