[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputGameID

# inputGameID

Indicates an already sent game

```tl
inputGameID#32c3e77 id:long access_hash:long = InputGame;
```

* ID : `#032c3e77`
* Schema : API , Layer 233
* Added : [Layer 57](../../layer/57/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputGameID/](https://tl.liveproto.dev/constructor/inputGameID/)
* Telegram docs : [core.telegram.org/constructor/inputGameID](https://core.telegram.org/constructor/inputGameID)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | game ID from Game constructor |
| `access_hash` | `long` | Required | access hash from Game constructor |

## Type

[`InputGame`](../../type/InputGame/README.md)

Other constructors of this type : [`inputGameShortName`](../../constructor/inputGameShortName/README.md)

## Related

[`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputMessageID`](../../constructor/inputMessageID/README.md) , [`inputBotAppID`](../../constructor/inputBotAppID/README.md) , [`inputGameShortName`](../../constructor/inputGameShortName/README.md) , [`inputMediaWidgetId`](../../constructor/inputMediaWidgetId/README.md) , [`inputStickerSetID`](../../constructor/inputStickerSetID/README.md) , [`inputAiComposeToneID`](../../constructor/inputAiComposeToneID/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md)

## Layer history

* [Layer 57](../../layer/57/README.md) : Added
