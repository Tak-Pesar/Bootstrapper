[Overview](../../README.md) / [Types](../../types.md) / [account](../../types.md#account) / ConnectedBots

# account.ConnectedBots

Info about currently connected business bots

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/account.ConnectedBots/](https://tl.liveproto.dev/type/account.ConnectedBots/)
* Telegram docs : [core.telegram.org/type/account.ConnectedBots](https://core.telegram.org/type/account.ConnectedBots)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`account.connectedBots`](../../constructor/account.connectedBots/README.md) | `#17d7f87b` | Info about currently connected business bots |

## Signature

```tl
account.connectedBots#17d7f87b connected_bots:Vector<ConnectedBot> users:Vector<User> = account.ConnectedBots;
```

## Used by

### Returned by 1

[`account.getConnectedBots`](../../method/account.getConnectedBots/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
