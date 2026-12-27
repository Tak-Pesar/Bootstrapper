[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / sendCustomRequest

# bots.sendCustomRequest

Sends a custom request; for bots only

```tl
bots.sendCustomRequest#aa2769ed custom_method:string params:DataJSON = DataJSON;
```

* ID : `#aa2769ed`
* Schema : API , Layer 233
* Added : [Layer 65](../../layer/65/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.sendCustomRequest/](https://tl.liveproto.dev/method/bots.sendCustomRequest/)
* Telegram docs : [core.telegram.org/method/bots.sendCustomRequest](https://core.telegram.org/method/bots.sendCustomRequest)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `custom_method` | `string` | Required | The method name |
| `params` | [`DataJSON`](../../type/DataJSON/README.md) | Required | JSON-serialized method parameters |

## Result

[`DataJSON`](../../type/DataJSON/README.md)

Constructors that can be returned : [`dataJSON`](../../constructor/dataJSON/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `DATA_JSON_INVALID` | The provided JSON data is invalid |
| 400 | `METHOD_INVALID` | The specified method is invalid |
| 400 | `USER_BOT_REQUIRED` | This method can only be called by a bot |

## Related

[`bots.setCustomVerification`](../../method/bots.setCustomVerification/README.md) , [`bots.invokeWebViewCustomMethod`](../../method/bots.invokeWebViewCustomMethod/README.md)

## Layer history

* [Layer 65](../../layer/65/README.md) : Added
