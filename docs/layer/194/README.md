[Overview](../../README.md) / [Layers](../../layers.md) / Layer 194

# Layer 194

Compared with layer 193

* Date : 2024-11-17
* Source : [tdlib/td](https://raw.githubusercontent.com/tdlib/td/679c7f95258ff0729b1be652edff01673c512508/td/generate/scheme/telegram_api.tl)
* Files : `telegram_api.tl` , `mtproto_api.tl`
* Previous : [Layer 193](../../layer/193/README.md)
* Next : [Layer 195](../../layer/195/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/194/](https://tl.liveproto.dev/layer/194/)

The previous layer was archived from another official client , so a few of these differences belong to the client and not to the layer : telegramdesktop/tdesktop , tdlib/td

## Methods `~1`

### Changed 1

```diff
- payments.botCancelStarsSubscription#57f9ece6 flags:# restore:flags.0?true user_id:InputUser invoice_slug:flags.1?string charge_id:flags.2?string = Bool;
+ payments.botCancelStarsSubscription#6dfa0622 flags:# restore:flags.0?true user_id:InputUser charge_id:string = Bool;
```

[`payments.botCancelStarsSubscription`](../../method/payments.botCancelStarsSubscription/README.md)

## Constructors `~2 -2`

### Changed 2

```diff
- messageActionPaymentSent#96163f56 flags:# recurring_init:flags.2?true recurring_used:flags.3?true currency:string total_amount:long invoice_slug:flags.0?string = MessageAction;
+ messageActionPaymentSent#c624b16e flags:# recurring_init:flags.2?true recurring_used:flags.3?true currency:string total_amount:long invoice_slug:flags.0?string subscription_until_date:flags.4?int = MessageAction;
- messageActionPaymentSentMe#8f31b327 flags:# recurring_init:flags.2?true recurring_used:flags.3?true currency:string total_amount:long payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string charge:PaymentCharge = MessageAction;
+ messageActionPaymentSentMe#ffa00ccc flags:# recurring_init:flags.2?true recurring_used:flags.3?true currency:string total_amount:long payload:bytes info:flags.0?PaymentRequestedInfo shipping_option_id:flags.1?string charge:PaymentCharge subscription_until_date:flags.4?int = MessageAction;
```

[`messageActionPaymentSent`](../../constructor/messageActionPaymentSent/README.md) , [`messageActionPaymentSentMe`](../../constructor/messageActionPaymentSentMe/README.md)

### Removed 2

```diff
- null#56730bcc = Null;
- updateBotSubscriptionExpire#2d13c6ee user_id:long payload:string invoice_slug:string until_date:int qts:int = Update;
```

[`null`](../../constructor/null/README.md)

## Types `-1`

### Removed 1

[`Null`](../../type/Null/README.md)
