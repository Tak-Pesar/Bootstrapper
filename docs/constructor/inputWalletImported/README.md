[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputWalletImported

# inputWalletImported

```tl
inputWalletImported#66a66a3b flags:# public_key:bytes anchor_public_key:flags.0?bytes proof:WalletOwnershipProof = InputWalletReplacement;
```

* ID : `#66a66a3b`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputWalletImported/](https://tl.liveproto.dev/constructor/inputWalletImported/)
* Telegram docs : [core.telegram.org/constructor/inputWalletImported](https://core.telegram.org/constructor/inputWalletImported)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `public_key` | `bytes` | Required |  |
| `anchor_public_key` | `bytes` | Optional `flags.0` |  |
| `proof` | [`WalletOwnershipProof`](../../type/WalletOwnershipProof/README.md) | Required |  |

## Type

[`InputWalletReplacement`](../../type/InputWalletReplacement/README.md)

Other constructors of this type : [`inputWalletNew`](../../constructor/inputWalletNew/README.md)

## Related

[`inputWalletNew`](../../constructor/inputWalletNew/README.md) , [`inputWalletCardSticker`](../../constructor/inputWalletCardSticker/README.md) , [`importedContact`](../../constructor/importedContact/README.md) , [`inputChannel`](../../constructor/inputChannel/README.md) , [`inputDocument`](../../constructor/inputDocument/README.md) , [`inputFile`](../../constructor/inputFile/README.md) , [`inputPhoto`](../../constructor/inputPhoto/README.md) , [`inputTheme`](../../constructor/inputTheme/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
