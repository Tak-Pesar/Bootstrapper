[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / replaceWallet

# wallet.replaceWallet

```tl
wallet.replaceWallet#d8c72eec flags:# wallet:InputWalletReplacement password:flags.0?InputCheckPasswordSRP = WalletState;
```

* ID : `#d8c72eec`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.replaceWallet/](https://tl.liveproto.dev/method/wallet.replaceWallet/)
* Telegram docs : [core.telegram.org/method/wallet.replaceWallet](https://core.telegram.org/method/wallet.replaceWallet)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `wallet` | [`InputWalletReplacement`](../../type/InputWalletReplacement/README.md) | Required |  |
| `password` | [`InputCheckPasswordSRP`](../../type/InputCheckPasswordSRP/README.md) | Optional `flags.0` |  |

## Result

[`WalletState`](../../type/WalletState/README.md)

Constructors that can be returned : [`walletStateEmpty`](../../constructor/walletStateEmpty/README.md) , [`walletState`](../../constructor/walletState/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
