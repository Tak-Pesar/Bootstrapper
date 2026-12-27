[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setDefaultHistoryTTL

# messages.setDefaultHistoryTTL

Changes the default value of the Time-To-Live setting, applied to all new chats

```tl
messages.setDefaultHistoryTTL#9eb51445 period:int = Bool;
```

* ID : `#9eb51445`
* Schema : API , Layer 233
* Added : [Layer 150](../../layer/150/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setDefaultHistoryTTL/](https://tl.liveproto.dev/method/messages.setDefaultHistoryTTL/)
* Telegram docs : [core.telegram.org/method/messages.setDefaultHistoryTTL](https://core.telegram.org/method/messages.setDefaultHistoryTTL)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `period` | `int` | Required | The new default Time-To-Live of all messages sent in new chats, in seconds |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `TTL_PERIOD_INVALID` | The specified TTL period is invalid |

## Related

[`messages.getDefaultHistoryTTL`](../../method/messages.getDefaultHistoryTTL/README.md) , [`messages.setHistoryTTL`](../../method/messages.setHistoryTTL/README.md) , [`messages.setDefaultReaction`](../../method/messages.setDefaultReaction/README.md) , [`messages.deleteHistory`](../../method/messages.deleteHistory/README.md) , [`messages.getHistory`](../../method/messages.getHistory/README.md) , [`messages.readHistory`](../../method/messages.readHistory/README.md) , [`messages.checkHistoryImport`](../../method/messages.checkHistoryImport/README.md) , [`messages.deleteSavedHistory`](../../method/messages.deleteSavedHistory/README.md)

## Layer history

* [Layer 150](../../layer/150/README.md) : Added
