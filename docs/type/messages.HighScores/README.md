[Overview](../../README.md) / [Types](../../types.md) / [messages](../../types.md#messages) / HighScores

# messages.HighScores

High scores (in games)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/messages.HighScores/](https://tl.liveproto.dev/type/messages.HighScores/)
* Telegram docs : [core.telegram.org/type/messages.HighScores](https://core.telegram.org/type/messages.HighScores)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`messages.highScores`](../../constructor/messages.highScores/README.md) | `#9a3bfd99` | Highscores in a game |

## Signature

```tl
messages.highScores#9a3bfd99 scores:Vector<HighScore> users:Vector<User> = messages.HighScores;
```

## Used by

### Returned by 2

[`messages.getGameHighScores`](../../method/messages.getGameHighScores/README.md) , [`messages.getInlineGameHighScores`](../../method/messages.getInlineGameHighScores/README.md)

## Layer history

* [Layer 57](../../layer/57/README.md) : Added
