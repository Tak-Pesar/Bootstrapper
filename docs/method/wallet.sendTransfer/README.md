[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / sendTransfer

# wallet.sendTransfer

```tl
wallet.sendTransfer#d9e5d9e2 flags:# data_normal:bytes data_gasless:flags.0?bytes user_id:InputUser random_id:long = Updates;
```

* ID : `#d9e5d9e2`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.sendTransfer/](https://tl.liveproto.dev/method/wallet.sendTransfer/)
* Telegram docs : [core.telegram.org/method/wallet.sendTransfer](https://core.telegram.org/method/wallet.sendTransfer)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `data_normal` | `bytes` | Required |  |
| `data_gasless` | `bytes` | Optional `flags.0` |  |
| `user_id` | [`InputUser`](../../type/InputUser/README.md) | Required |  |
| `random_id` | `long` | Required |  |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
