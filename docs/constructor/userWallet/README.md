[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / userWallet

# userWallet

```tl
userWallet#454d2737 flags:# address:string balance:long public_key:flags.0?bytes state_init:flags.0?bytes = UserWallet;
```

* ID : `#454d2737`
* Schema : API , Layer 233
* Added : [Layer 233](../../layer/233/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/userWallet/](https://tl.liveproto.dev/constructor/userWallet/)
* Telegram docs : [core.telegram.org/constructor/userWallet](https://core.telegram.org/constructor/userWallet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `address` | `string` | Required |  |
| `balance` | `long` | Required |  |
| `public_key` | `bytes` | Optional `flags.0` |  |
| `state_init` | `bytes` | Optional `flags.0` |  |

## Type

[`UserWallet`](../../type/UserWallet/README.md)

## Related

[`walletUserAddress`](../../constructor/walletUserAddress/README.md) , [`walletTransactionPeerUser`](../../constructor/walletTransactionPeerUser/README.md) , [`user`](../../constructor/user/README.md) , [`inputUser`](../../constructor/inputUser/README.md) , [`notifyUsers`](../../constructor/notifyUsers/README.md) , [`peerUser`](../../constructor/peerUser/README.md) , [`updateUser`](../../constructor/updateUser/README.md) , [`userEmpty`](../../constructor/userEmpty/README.md)

## Layer history

* [Layer 233](../../layer/233/README.md) : Added
