[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / setJoinChatResults

# bots.setJoinChatResults

```tl
bots.setJoinChatResults#e71a4810 query_id:long result:JoinChatBotResult = Bool;
```

* ID : `#e71a4810`
* Schema : API , Layer 233
* Added : [Layer 226](../../layer/226/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.setJoinChatResults/](https://tl.liveproto.dev/method/bots.setJoinChatResults/)
* Telegram docs : [core.telegram.org/method/bots.setJoinChatResults](https://core.telegram.org/method/bots.setJoinChatResults)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `query_id` | `long` | Required |  |
| `result` | [`JoinChatBotResult`](../../type/JoinChatBotResult/README.md) | Required |  |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Layer history

* [Layer 226](../../layer/226/README.md) : Added
