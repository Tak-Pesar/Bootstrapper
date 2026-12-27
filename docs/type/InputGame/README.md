[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InputGame

# InputGame

A game to send

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InputGame/](https://tl.liveproto.dev/type/InputGame/)
* Telegram docs : [core.telegram.org/type/InputGame](https://core.telegram.org/type/InputGame)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inputGameID`](../../constructor/inputGameID/README.md) | `#032c3e77` | Indicates an already sent game |
| [`inputGameShortName`](../../constructor/inputGameShortName/README.md) | `#c331e80a` | Game by short name |

## Signature

```tl
inputGameID#32c3e77 id:long access_hash:long = InputGame;
inputGameShortName#c331e80a bot_id:InputUser short_name:string = InputGame;
```

## Used by

### Contained in 1

[`inputMediaGame`](../../constructor/inputMediaGame/README.md)

## Layer history

* [Layer 57](../../layer/57/README.md) : Added
