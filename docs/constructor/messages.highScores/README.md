[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / highScores

# messages.highScores

Highscores in a game

```tl
messages.highScores#9a3bfd99 scores:Vector<HighScore> users:Vector<User> = messages.HighScores;
```

* ID : `#9a3bfd99`
* Schema : API , Layer 233
* Added : [Layer 57](../../layer/57/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.highScores/](https://tl.liveproto.dev/constructor/messages.highScores/)
* Telegram docs : [core.telegram.org/constructor/messages.highScores](https://core.telegram.org/constructor/messages.highScores)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `scores` | `Vector<`[`HighScore`](../../type/HighScore/README.md)`>` | Required | Highscores |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users, associated to the highscores |

## Type

[`messages.HighScores`](../../type/messages.HighScores/README.md)

## Layer history

* [Layer 57](../../layer/57/README.md) : Added
