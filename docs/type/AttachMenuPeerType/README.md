[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / AttachMenuPeerType

# AttachMenuPeerType

Indicates a supported peer type for a bot mini app attachment menu

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/AttachMenuPeerType/](https://tl.liveproto.dev/type/AttachMenuPeerType/)
* Telegram docs : [core.telegram.org/type/AttachMenuPeerType](https://core.telegram.org/type/AttachMenuPeerType)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`attachMenuPeerTypeSameBotPM`](../../constructor/attachMenuPeerTypeSameBotPM/README.md) | `#7d6be90e` | The bot attachment menu entry is available in the chat with the bot that offers it |
| [`attachMenuPeerTypeBotPM`](../../constructor/attachMenuPeerTypeBotPM/README.md) | `#c32bfa1a` | The bot attachment menu entry is available in private chats with other bots (excluding the bot that offers the current attachment menu) |
| [`attachMenuPeerTypePM`](../../constructor/attachMenuPeerTypePM/README.md) | `#f146d31f` | The bot attachment menu entry is available in private chats with other users (not bots) |
| [`attachMenuPeerTypeChat`](../../constructor/attachMenuPeerTypeChat/README.md) | `#0509113f` | The bot attachment menu entry is available in groups and supergroups |
| [`attachMenuPeerTypeBroadcast`](../../constructor/attachMenuPeerTypeBroadcast/README.md) | `#7bfbdefc` | The bot attachment menu entry is available in channels |

## Signature

```tl
attachMenuPeerTypeSameBotPM#7d6be90e = AttachMenuPeerType;
attachMenuPeerTypeBotPM#c32bfa1a = AttachMenuPeerType;
attachMenuPeerTypePM#f146d31f = AttachMenuPeerType;
attachMenuPeerTypeChat#509113f = AttachMenuPeerType;
attachMenuPeerTypeBroadcast#7bfbdefc = AttachMenuPeerType;
```

## Used by

### Contained in 1

[`attachMenuBot`](../../constructor/attachMenuBot/README.md)

## Layer history

* [Layer 142](../../layer/142/README.md) : Added
