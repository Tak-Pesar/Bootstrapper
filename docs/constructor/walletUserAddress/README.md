[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / walletUserAddress

# walletUserAddress

```tl
walletUserAddress#fe78eecc flags:# user_id:flags.0?long address:string public_key:bytes = WalletUserAddress;
```

* ID : `#fe78eecc`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/walletUserAddress/](https://tl.liveproto.dev/constructor/walletUserAddress/)
* Telegram docs : [core.telegram.org/constructor/walletUserAddress](https://core.telegram.org/constructor/walletUserAddress)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `user_id` | `long` | Optional `flags.0` |  |
| `address` | `string` | Required |  |
| `public_key` | `bytes` | Required |  |

## Type

[`WalletUserAddress`](../../type/WalletUserAddress/README.md)

## Related

[`userWallet`](../../constructor/userWallet/README.md) , [`walletTransactionPeerAddress`](../../constructor/walletTransactionPeerAddress/README.md) , [`walletTransactionPeerUser`](../../constructor/walletTransactionPeerUser/README.md) , [`user`](../../constructor/user/README.md) , [`inputUser`](../../constructor/inputUser/README.md) , [`notifyUsers`](../../constructor/notifyUsers/README.md) , [`peerUser`](../../constructor/peerUser/README.md) , [`postAddress`](../../constructor/postAddress/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
