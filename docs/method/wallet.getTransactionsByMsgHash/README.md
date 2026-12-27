[Overview](../../README.md) / [Methods](../../methods.md) / [wallet](../../methods.md#wallet) / getTransactionsByMsgHash

# wallet.getTransactionsByMsgHash

```tl
wallet.getTransactionsByMsgHash#a6bb795d msg_hash:Vector<string> = wallet.Transactions;
```

* ID : `#a6bb795d`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/method/wallet.getTransactionsByMsgHash/](https://tl.liveproto.dev/method/wallet.getTransactionsByMsgHash/)
* Telegram docs : [core.telegram.org/method/wallet.getTransactionsByMsgHash](https://core.telegram.org/method/wallet.getTransactionsByMsgHash)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `msg_hash` | `Vector<string>` | Required |  |

## Result

[`wallet.Transactions`](../../type/wallet.Transactions/README.md)

Constructors that can be returned : [`wallet.transactions`](../../constructor/wallet.transactions/README.md)

## Related

[`wallet.getTransactionsByIDs`](../../method/wallet.getTransactionsByIDs/README.md) , [`wallet.getTransactions`](../../method/wallet.getTransactions/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
