[Overview](../../README.md) / [Types](../../types.md) / [payments](../../types.md#payments) / CheckedGiftCode

# payments.CheckedGiftCode

Info about a Telegram Premium Giftcode

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/payments.CheckedGiftCode/](https://tl.liveproto.dev/type/payments.CheckedGiftCode/)
* Telegram docs : [core.telegram.org/type/payments.CheckedGiftCode](https://core.telegram.org/type/payments.CheckedGiftCode)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`payments.checkedGiftCode`](../../constructor/payments.checkedGiftCode/README.md) | `#eb983f8f` | Contains info about a Telegram Premium giftcode link |

## Signature

```tl
payments.checkedGiftCode#eb983f8f flags:# via_giveaway:flags.2?true from_id:flags.4?Peer giveaway_msg_id:flags.3?int to_id:flags.0?long date:int days:int used_date:flags.1?int chats:Vector<Chat> users:Vector<User> = payments.CheckedGiftCode;
```

## Used by

### Returned by 1

[`payments.checkGiftCode`](../../method/payments.checkGiftCode/README.md)

## Layer history

* [Layer 166](../../layer/166/README.md) : Added
