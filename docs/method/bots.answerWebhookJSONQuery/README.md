[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / answerWebhookJSONQuery

# bots.answerWebhookJSONQuery

Answers a custom query; for bots only

```tl
bots.answerWebhookJSONQuery#e6213f4d query_id:long data:DataJSON = Bool;
```

* ID : `#e6213f4d`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.answerWebhookJSONQuery/](https://tl.liveproto.dev/method/bots.answerWebhookJSONQuery/)
* Telegram docs : [core.telegram.org/method/bots.answerWebhookJSONQuery](https://core.telegram.org/method/bots.answerWebhookJSONQuery)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `query_id` | `long` | Required | Identifier of a custom query |
| `data` | [`DataJSON`](../../type/DataJSON/README.md) | Required | JSON-serialized answer to the query |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `DATA_JSON_INVALID` | The provided JSON data is invalid |
| 400 | `QUERY_ID_INVALID` | The query ID is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
