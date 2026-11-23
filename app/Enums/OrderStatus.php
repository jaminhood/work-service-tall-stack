<?php

namespace App\Enums;

enum OrderStatus: string
{
  case PendingContact = 'pending_contact';
  case Contacted = 'contacted';
  case Quoted = 'quoted';
  case AwaitingPayment = 'awaiting_payment';
  case InProgress = 'in_progress';
  case Completed = 'completed';
  case Cancelled = 'cancelled';
}
