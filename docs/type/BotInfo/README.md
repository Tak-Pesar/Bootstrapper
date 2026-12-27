[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / BotInfo

# BotInfo

Info about bots (available bot commands, etc)

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/BotInfo/](https://tl.liveproto.dev/type/BotInfo/)
* Telegram docs : [core.telegram.org/type/BotInfo](https://core.telegram.org/type/BotInfo)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`botInfo`](../../constructor/botInfo/README.md) | `#4d8a0299` | Info about bots (available bot commands, etc) |

## Signature

```tl
botInfo#4d8a0299 flags:# has_preview_medias:flags.6?true user_id:flags.0?long description:flags.1?string description_photo:flags.4?Photo description_document:flags.5?Document commands:flags.2?Vector<BotCommand> menu_button:flags.3?BotMenuButton privacy_policy_url:flags.7?string app_settings:flags.8?BotAppSettings verifier_settings:flags.9?BotVerifierSettings = BotInfo;
```

## Used by

### Contained in 3

[`channelFull`](../../constructor/channelFull/README.md) , [`chatFull`](../../constructor/chatFull/README.md) , [`userFull`](../../constructor/userFull/README.md)

## Layer history

* [Layer 31](../../layer/31/README.md) : Added
