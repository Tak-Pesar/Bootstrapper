[Overview](../../README.md) / [Methods](../../methods.md) / [help](../../methods.md#help) / setBotUpdatesStatus

# help.setBotUpdatesStatus

Informs the server about the number of pending bot updates if they haven't been processed for a long time; for bots only

```tl
help.setBotUpdatesStatus#ec22cfcd pending_updates_count:int message:string = Bool;
```

* ID : `#ec22cfcd`
* Schema : API , Layer 233
* Added : [Layer 58](../../layer/58/README.md)
* LiveProto TL : [tl.liveproto.dev/method/help.setBotUpdatesStatus/](https://tl.liveproto.dev/method/help.setBotUpdatesStatus/)
* Telegram docs : [core.telegram.org/method/help.setBotUpdatesStatus](https://core.telegram.org/method/help.setBotUpdatesStatus)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `pending_updates_count` | `int` | Required | Number of pending updates |
| `message` | `string` | Required | Error message, if present |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Layer history

* [Layer 58](../../layer/58/README.md) : Added
