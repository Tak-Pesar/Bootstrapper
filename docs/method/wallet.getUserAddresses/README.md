[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / getUserAddresses

# wallet.getUserAddresses

```tl
wallet.getUserAddresses#5275dfdd flags:# force:flags.0?true id:Vector<InputUser> addresses:Vector<string> = wallet.UserAddresses;
```

* ID : `#5275dfdd`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.getUserAddresses/](https://tl.liveproto.dev/method/wallet.getUserAddresses/)
* Telegram docs : [core.telegram.org/method/wallet.getUserAddresses](https://core.telegram.org/method/wallet.getUserAddresses)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `force` | `true` | Flag `flags.0` |  |
| `id` | `Vector<`[`InputUser`](../../type/InputUser/README.md)`>` | Required |  |
| `addresses` | `Vector<string>` | Required |  |

## Result

[`wallet.UserAddresses`](../../type/wallet.UserAddresses/README.md)

Constructors that can be returned : [`wallet.userAddresses`](../../constructor/wallet.userAddresses/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
