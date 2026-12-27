[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / AttachMenuBots

# AttachMenuBots

Represents a list of bot mini apps that can be launched from the attachment menu

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/AttachMenuBots/](https://tl.liveproto.dev/type/AttachMenuBots/)
* Telegram docs : [core.telegram.org/type/AttachMenuBots](https://core.telegram.org/type/AttachMenuBots)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`attachMenuBotsNotModified`](../../constructor/attachMenuBotsNotModified/README.md) | `#f1d88a5c` | The list of bot mini apps hasn't changed |
| [`attachMenuBots`](../../constructor/attachMenuBots/README.md) | `#3c4301c0` | Represents a list of bot mini apps that can be launched from the attachment menu |

## Signature

```tl
attachMenuBotsNotModified#f1d88a5c = AttachMenuBots;
attachMenuBots#3c4301c0 hash:long bots:Vector<AttachMenuBot> users:Vector<User> = AttachMenuBots;
```

## Used by

### Returned by 1

[`messages.getAttachMenuBots`](../../method/messages.getAttachMenuBots/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
