[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / game

# game

Indicates an already sent game

```tl
game#bdf9653b flags:# id:long access_hash:long short_name:string title:string description:string photo:Photo document:flags.0?Document = Game;
```

* ID : `#bdf9653b`
* Schema : API , Layer 233
* Added : [Layer 57](../../layer/57/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/game/](https://tl.liveproto.dev/constructor/game/)
* Telegram docs : [core.telegram.org/constructor/game](https://core.telegram.org/constructor/game)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `long` | Required | ID of the game |
| `access_hash` | `long` | Required | Access hash of the game |
| `short_name` | `string` | Required | Short name for the game |
| `title` | `string` | Required | Title of the game |
| `description` | `string` | Required | Game description |
| `photo` | [`Photo`](../../type/Photo/README.md) | Required | Game preview |
| `document` | [`Document`](../../type/Document/README.md) | Optional `flags.0` | Optional attached document |

## Type

[`Game`](../../type/Game/README.md)

## Related

[`inputGameID`](../../constructor/inputGameID/README.md) , [`inputMediaGame`](../../constructor/inputMediaGame/README.md) , [`messageMediaGame`](../../constructor/messageMediaGame/README.md) , [`inlineButtonTypeGame`](../../constructor/inlineButtonTypeGame/README.md) , [`inputGameShortName`](../../constructor/inputGameShortName/README.md) , [`messageActionGameScore`](../../constructor/messageActionGameScore/README.md) , [`updateEmojiGameInfo`](../../constructor/updateEmojiGameInfo/README.md) , [`inputBotInlineMessageGame`](../../constructor/inputBotInlineMessageGame/README.md)

## Layer history

* [Layer 57](../../layer/57/README.md) : Added
