[Overview](../../README.md) / [Types](../../types.md) / [wallet](../../types.md#wallet) / Transactions

# wallet.Transactions

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/wallet.Transactions/](https://tl.liveproto.dev/type/wallet.Transactions/)
* Telegram docs : [core.telegram.org/type/wallet.Transactions](https://core.telegram.org/type/wallet.Transactions)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`wallet.transactions`](../../constructor/wallet.transactions/README.md) | `#4322d5a5` |  |

## Signature

```tl
wallet.transactions#4322d5a5 flags:# balance:long transactions:Vector<WalletTransaction> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = wallet.Transactions;
```

## Used by

### Returned by 3

[`wallet.getTransactions`](../../method/wallet.getTransactions/README.md) , [`wallet.getTransactionsByIDs`](../../method/wallet.getTransactionsByIDs/README.md) , [`wallet.getTransactionsByMsgHash`](../../method/wallet.getTransactionsByMsgHash/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
