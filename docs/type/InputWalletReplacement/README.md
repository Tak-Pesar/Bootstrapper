[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputWalletReplacement

# InputWalletReplacement

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputWalletReplacement/](https://tl.liveproto.dev/type/InputWalletReplacement/)
* Telegram docs : [core.telegram.org/type/InputWalletReplacement](https://core.telegram.org/type/InputWalletReplacement)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputWalletNew`](../../constructor/inputWalletNew/README.md) | `#63a440dc` |  |
| [`inputWalletImported`](../../constructor/inputWalletImported/README.md) | `#66a66a3b` |  |

## Signature

```tl
inputWalletNew#63a440dc = InputWalletReplacement;
inputWalletImported#66a66a3b flags:# public_key:bytes anchor_public_key:flags.0?bytes proof:WalletOwnershipProof = InputWalletReplacement;
```

## Used by

### Accepted by 1

[`wallet.replaceWallet`](../../method/wallet.replaceWallet/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
