[Overview](../../README.md) / [Constructors](../../constructors.md) / [wallet](../../constructors.md#wallet) / transactions

# wallet.transactions

```tl
wallet.transactions#4322d5a5 flags:# balance:long transactions:Vector<WalletTransaction> next_offset:flags.0?string chats:Vector<Chat> users:Vector<User> = wallet.Transactions;
```

* ID : `#4322d5a5`
* Schema : API , Layer 233
* Added : [Layer 230](../../layer/230/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/wallet.transactions/](https://tl.liveproto.dev/constructor/wallet.transactions/)
* Telegram docs : [core.telegram.org/constructor/wallet.transactions](https://core.telegram.org/constructor/wallet.transactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `balance` | `long` | Required |  |
| `transactions` | `Vector<`[`WalletTransaction`](../../type/WalletTransaction/README.md)`>` | Required |  |
| `next_offset` | `string` | Optional `flags.0` |  |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required |  |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required |  |

## Type

[`wallet.Transactions`](../../type/wallet.Transactions/README.md)

## Layer history

* [Layer 230](../../layer/230/README.md) : Added
