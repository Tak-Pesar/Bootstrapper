[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / Game

# Game

Indicates an already sent game

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/Game/](https://tl.liveproto.dev/type/Game/)
* Telegram docs : [core.telegram.org/type/Game](https://core.telegram.org/type/Game)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`game`](../../constructor/game/README.md) | `#bdf9653b` | Indicates an already sent game |

## Signature

```tl
game#bdf9653b flags:# id:long access_hash:long short_name:string title:string description:string photo:Photo document:flags.0?Document = Game;
```

## Used by

### Contained in 1

[`messageMediaGame`](../../constructor/messageMediaGame/README.md)

## Layer history

* [Layer 57](../../layer/57/README.md) : Added
