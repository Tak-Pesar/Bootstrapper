[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / getTransactions

# wallet.getTransactions

```tl
wallet.getTransactions#a8830a83 flags:# inbound:flags.0?true outbound:flags.1?true offset:string limit:int = wallet.Transactions;
```

* ID : `#a8830a83`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.getTransactions/](https://tl.liveproto.dev/method/wallet.getTransactions/)
* Telegram docs : [core.telegram.org/method/wallet.getTransactions](https://core.telegram.org/method/wallet.getTransactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `inbound` | `true` | Flag `flags.0` |  |
| `outbound` | `true` | Flag `flags.1` |  |
| `offset` | `string` | Required |  |
| `limit` | `int` | Required |  |

## Result

[`wallet.Transactions`](../../type/wallet.Transactions/README.md)

Constructors that can be returned : [`wallet.transactions`](../../constructor/wallet.transactions/README.md)

## Related

[`wallet.getTransactionsByIDs`](../../method/wallet.getTransactionsByIDs/README.md) , [`wallet.getTransactionsByMsgHash`](../../method/wallet.getTransactionsByMsgHash/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
