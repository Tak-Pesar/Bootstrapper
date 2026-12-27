[Overview](../../README.md) / [Constructors](../../constructors.md) / [account](../../constructors.md#account) / connectedBots

# account.connectedBots

Info about currently connected business bots

```tl
account.connectedBots#17d7f87b connected_bots:Vector<ConnectedBot> users:Vector<User> = account.ConnectedBots;
```

* ID : `#17d7f87b`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/account.connectedBots/](https://tl.liveproto.dev/constructor/account.connectedBots/)
* Telegram docs : [core.telegram.org/constructor/account.connectedBots](https://core.telegram.org/constructor/account.connectedBots)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `connected_bots` | `Vector<`[`ConnectedBot`](../../type/ConnectedBot/README.md)`>` | Required | Info about the connected bots |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Bot information |

## Type

[`account.ConnectedBots`](../../type/account.ConnectedBots/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
