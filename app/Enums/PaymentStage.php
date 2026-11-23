<?php

namespace App\Enums;

enum PaymentStage: string
{
  case Deposit = 'deposit';   // 50% before commencement
  case Progress = 'progress'; // 25% mid-way
  case Final = 'final';       // 25% after completion

  public function percentage(): int
  {
    return match ($this) {
      self::Deposit => 50,
      self::Progress => 25,
      self::Final => 25,
    };
  }
}
