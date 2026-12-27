[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / AttachMenuBot

# AttachMenuBot

Represents a bot mini app that can be launched from the attachment menu

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/AttachMenuBot/](https://tl.liveproto.dev/type/AttachMenuBot/)
* Telegram docs : [core.telegram.org/type/AttachMenuBot](https://core.telegram.org/type/AttachMenuBot)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`attachMenuBot`](../../constructor/attachMenuBot/README.md) | `#d90d8dfe` | Represents a bot mini app that can be launched from the attachment/side menu |

## Signature

```tl
attachMenuBot#d90d8dfe flags:# inactive:flags.0?true has_settings:flags.1?true request_write_access:flags.2?true show_in_attach_menu:flags.3?true show_in_side_menu:flags.4?true side_menu_disclaimer_needed:flags.5?true bot_id:long short_name:string peer_types:flags.3?Vector<AttachMenuPeerType> icons:Vector<AttachMenuBotIcon> = AttachMenuBot;
```

## Used by

### Contained in 2

[`attachMenuBots`](../../constructor/attachMenuBots/README.md) , [`attachMenuBotsBot`](../../constructor/attachMenuBotsBot/README.md)

## Layer history

* [Layer 140](../../layer/140/README.md) : Added
