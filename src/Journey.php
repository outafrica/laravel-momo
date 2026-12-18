<?php

namespace Outafrica\Momo;

/**
 * What the payment is for. The app's screen decides it.
 */
enum Journey: string
{
    case SendMoney = 'send_money';
    case PayBill = 'pay_bill';
    case BuyGoods = 'buy_goods';
    case PayBusinessPhone = 'pay_business_phone';
    case TopUp = 'top_up';
}
