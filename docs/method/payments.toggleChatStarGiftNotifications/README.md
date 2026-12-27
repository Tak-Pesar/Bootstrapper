[Overview](../../README.md) / [Methods](../../methods.md) / [payments](../../methods.md#payments) / toggleChatStarGiftNotifications

# payments.toggleChatStarGiftNotifications

Enables or disables the reception of notifications every time a gift is received by the specified channel, can only be invoked by admins with post\_messages admin rights

```tl
payments.toggleChatStarGiftNotifications#60eaefa1 flags:# enabled:flags.0?true peer:InputPeer = Bool;
```

* ID : `#60eaefa1`
* Schema : API , Layer 233
* Added : [Layer 198](../../layer/198/README.md)
* LiveProto TL : [tl.liveproto.dev/method/payments.toggleChatStarGiftNotifications/](https://tl.liveproto.dev/method/payments.toggleChatStarGiftNotifications/)
* Telegram docs : [core.telegram.org/method/payments.toggleChatStarGiftNotifications](https://core.telegram.org/method/payments.toggleChatStarGiftNotifications)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `enabled` | `true` | Flag `flags.0` | Whether to enable or disable reception of notifications in the form of [messageActionStarGiftUnique](../../constructor/messageActionStarGiftUnique/README.md) and [messageActionStarGift](../../constructor/messageActionStarGift/README.md) service messages from the channel |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | The channel for which to receive or not receive notifications |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`payments.toggleStarGiftsPinnedToTop`](../../method/payments.toggleStarGiftsPinnedToTop/README.md) , [`payments.convertStarGift`](../../method/payments.convertStarGift/README.md) , [`payments.craftStarGift`](../../method/payments.craftStarGift/README.md) , [`payments.deleteStarGift`](../../method/payments.deleteStarGift/README.md) , [`payments.depositStarGift`](../../method/payments.depositStarGift/README.md) , [`payments.displayStarGift`](../../method/payments.displayStarGift/README.md) , [`payments.getStarGifts`](../../method/payments.getStarGifts/README.md) , [`payments.saveStarGift`](../../method/payments.saveStarGift/README.md)

## Layer history

* [Layer 198](../../layer/198/README.md) : Added
