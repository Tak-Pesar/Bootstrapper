[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ConnectedBot

# ConnectedBot

Contains info about a connected business bot

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ConnectedBot/](https://tl.liveproto.dev/type/ConnectedBot/)
* Telegram docs : [core.telegram.org/type/ConnectedBot](https://core.telegram.org/type/ConnectedBot)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`connectedBot`](../../constructor/connectedBot/README.md) | `#033ed001` | Contains info about a connected business bot |

## Signature

```tl
connectedBot#33ed001 flags:# bot_id:long recipients:BusinessBotRecipients rights:BusinessBotRights device:flags.0?string date:flags.1?int location:flags.2?string = ConnectedBot;
```

## Used by

### Contained in 1

[`account.connectedBots`](../../constructor/account.connectedBots/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
