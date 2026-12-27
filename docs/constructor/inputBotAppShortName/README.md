[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBotAppShortName

# inputBotAppShortName

Used to fetch information about a direct link Mini App by its short name

```tl
inputBotAppShortName#908c0407 bot_id:InputUser short_name:string = InputBotApp;
```

* ID : `#908c0407`
* Schema : API , Layer 233
* Added : [Layer 154](../../layer/154/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBotAppShortName/](https://tl.liveproto.dev/constructor/inputBotAppShortName/)
* Telegram docs : [core.telegram.org/constructor/inputBotAppShortName](https://core.telegram.org/constructor/inputBotAppShortName)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot_id` | [`InputUser`](../../type/InputUser/README.md) | Required | ID of the bot that owns the bot mini app |
| `short_name` | `string` | Required | Short name, obtained from a Direct Mini App deep link |

## Type

[`InputBotApp`](../../type/InputBotApp/README.md)

Other constructors of this type : [`inputBotAppID`](../../constructor/inputBotAppID/README.md)

## Related

[`inputBotAppID`](../../constructor/inputBotAppID/README.md) , [`inputGameShortName`](../../constructor/inputGameShortName/README.md) , [`inputStickerSetShortName`](../../constructor/inputStickerSetShortName/README.md) , [`botApp`](../../constructor/botApp/README.md) , [`botAppSettings`](../../constructor/botAppSettings/README.md) , [`inputAppEvent`](../../constructor/inputAppEvent/README.md) , [`botAppNotModified`](../../constructor/botAppNotModified/README.md) , [`inputBotInlineResult`](../../constructor/inputBotInlineResult/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Added
