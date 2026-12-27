[Overview](../../README.md) / [Constructors](../../constructors.md) / [updates](../../constructors.md#updates) / state

# updates.state

Updates state

```tl
updates.state#a56c2a3e pts:int qts:int date:int seq:int unread_count:int = updates.State;
```

* ID : `#a56c2a3e`
* Schema : API , Layer 233
* Added : [Layer 1](../../layer/1/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/updates.state/](https://tl.liveproto.dev/constructor/updates.state/)
* Telegram docs : [core.telegram.org/constructor/updates.state](https://core.telegram.org/constructor/updates.state)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `pts` | `int` | Required | Number of events occurred in a text box |
| `qts` | `int` | Required | Position in a sequence of updates in secret chats. For further details refer to article secret chats |
| `date` | `int` | Required | Date of condition |
| `seq` | `int` | Required | Number of sent updates |
| `unread_count` | `int` | Required | Number of unread messages |

## Type

[`updates.State`](../../type/updates.State/README.md)

## Layer history

* [Layer 8](../../layer/8/README.md) : Changed
* [Layer 1](../../layer/1/README.md) : Added
