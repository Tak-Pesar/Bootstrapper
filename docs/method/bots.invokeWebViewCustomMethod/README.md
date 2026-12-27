[Overview](../../README.md) / [Methods](../../methods.md) / [bots](../../methods.md#bots) / invokeWebViewCustomMethod

# bots.invokeWebViewCustomMethod

Send a custom request from a mini bot app, triggered by a web\_app\_invoke\_custom\_method event

```tl
bots.invokeWebViewCustomMethod#87fc5e7 bot:InputUser custom_method:string params:DataJSON = DataJSON;
```

* ID : `#087fc5e7`
* Schema : API , Layer 233
* Added : [Layer 162](../../layer/162/README.md)
* LiveProto TL : [tl.liveproto.dev/method/bots.invokeWebViewCustomMethod/](https://tl.liveproto.dev/method/bots.invokeWebViewCustomMethod/)
* Telegram docs : [core.telegram.org/method/bots.invokeWebViewCustomMethod](https://core.telegram.org/method/bots.invokeWebViewCustomMethod)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot` | [`InputUser`](../../type/InputUser/README.md) | Required | Identifier of the bot associated to the mini bot app |
| `custom_method` | `string` | Required | Identifier of the custom method to invoke |
| `params` | [`DataJSON`](../../type/DataJSON/README.md) | Required | Method parameters |

## Result

[`DataJSON`](../../type/DataJSON/README.md)

Constructors that can be returned : [`dataJSON`](../../constructor/dataJSON/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `BOT_INVALID` | This is not a valid bot |
| 400 | `DATA_JSON_INVALID` | The provided JSON data is invalid |
| 400 | `METHOD_INVALID` | The specified method is invalid |

## Related

[`bots.requestWebViewButton`](../../method/bots.requestWebViewButton/README.md) , [`bots.getRequestedWebViewButton`](../../method/bots.getRequestedWebViewButton/README.md) , [`bots.sendCustomRequest`](../../method/bots.sendCustomRequest/README.md) , [`bots.setCustomVerification`](../../method/bots.setCustomVerification/README.md)

## Layer history

* [Layer 162](../../layer/162/README.md) : Added
