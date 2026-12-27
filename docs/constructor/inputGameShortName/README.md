[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / inputGameShortName

# inputGameShortName

Game by short name

```tl
inputGameShortName#c331e80a bot_id:InputUser short_name:string = InputGame;
```

* ID : `#c331e80a`
* Schema : API , Layer 233
* Added : [Layer 57](../../layer/57/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/inputGameShortName/](https://tl.liveproto.dev/constructor/inputGameShortName/)
* Telegram docs : [core.telegram.org/constructor/inputGameShortName](https://core.telegram.org/constructor/inputGameShortName)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `bot_id` | [`InputUser`](../../type/InputUser/README.md) | Required | The bot that provides the game |
| `short_name` | `string` | Required | The game's short name, usually obtained from a game link |

## Type

[`InputGame`](../../type/InputGame/README.md)

Other constructors of this type : [`inputGameID`](../../constructor/inputGameID/README.md)

## Related

[`inputBotAppShortName`](../../constructor/inputBotAppShortName/README.md) , [`inputStickerSetShortName`](../../constructor/inputStickerSetShortName/README.md) , [`inputGameID`](../../constructor/inputGameID/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md) , [`inputBotInlineResultGame`](../../constructor/inputBotInlineResultGame/README.md) , [`inputMessageEntityMentionName`](../../constructor/inputMessageEntityMentionName/README.md) , [`game`](../../constructor/game/README.md)

## Layer history

* [Layer 57](../../layer/57/README.md) : Added
