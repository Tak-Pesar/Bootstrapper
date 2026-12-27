[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputBotAppID

# inputBotAppID

Used to fetch information about a direct link Mini App by its ID

```tl
inputBotAppID#a920bd7a id:long access_hash:long = InputBotApp;
```

* ID : `#a920bd7a`
* Schema : API , Layer 233
* Added : [Layer 154](../../layer/154/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputBotAppID/](https://tl.liveproto.dev/constructor/inputBotAppID/)
* Telegram docs : [core.telegram.org/constructor/inputBotAppID](https://core.telegram.org/constructor/inputBotAppID)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | direct link Mini App ID |
| `access_hash` | `long` | Required | Access hash, obtained from the [botApp](../../constructor/botApp/README.md) constructor |

## Type

[`InputBotApp`](../../type/InputBotApp/README.md)

Other constructors of this type : [`inputBotAppShortName`](../../constructor/inputBotAppShortName/README.md)

## Related

[`inputBotAppShortName`](../../constructor/inputBotAppShortName/README.md) , [`inputBotInlineMessageID`](../../constructor/inputBotInlineMessageID/README.md) , [`inputBotInlineMessageID64`](../../constructor/inputBotInlineMessageID64/README.md) , [`inputBotInlineMessageWidgetId`](../../constructor/inputBotInlineMessageWidgetId/README.md) , [`botApp`](../../constructor/botApp/README.md) , [`botAppSettings`](../../constructor/botAppSettings/README.md) , [`inputAppEvent`](../../constructor/inputAppEvent/README.md) , [`inputGameID`](../../constructor/inputGameID/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Added
