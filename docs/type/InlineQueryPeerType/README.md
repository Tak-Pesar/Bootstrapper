[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / InlineQueryPeerType

# InlineQueryPeerType

Inline query peer type

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/InlineQueryPeerType/](https://tl.liveproto.dev/type/InlineQueryPeerType/)
* Telegram docs : [core.telegram.org/type/InlineQueryPeerType](https://core.telegram.org/type/InlineQueryPeerType)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`inlineQueryPeerTypeSameBotPM`](../../constructor/inlineQueryPeerTypeSameBotPM/README.md) | `#3081ed9d` | Peer type: private chat with the bot itself |
| [`inlineQueryPeerTypePM`](../../constructor/inlineQueryPeerTypePM/README.md) | `#833c0fac` | Peer type: private chat |
| [`inlineQueryPeerTypeChat`](../../constructor/inlineQueryPeerTypeChat/README.md) | `#d766c50a` | Peer type: chat |
| [`inlineQueryPeerTypeMegagroup`](../../constructor/inlineQueryPeerTypeMegagroup/README.md) | `#5ec4be43` | Peer type: supergroup |
| [`inlineQueryPeerTypeBroadcast`](../../constructor/inlineQueryPeerTypeBroadcast/README.md) | `#6334ee9a` | Peer type: channel |
| [`inlineQueryPeerTypeBotPM`](../../constructor/inlineQueryPeerTypeBotPM/README.md) | `#0e3b2d0c` | Peer type: private chat with a bot |

## Signature

```tl
inlineQueryPeerTypeSameBotPM#3081ed9d = InlineQueryPeerType;
inlineQueryPeerTypePM#833c0fac = InlineQueryPeerType;
inlineQueryPeerTypeChat#d766c50a = InlineQueryPeerType;
inlineQueryPeerTypeMegagroup#5ec4be43 = InlineQueryPeerType;
inlineQueryPeerTypeBroadcast#6334ee9a = InlineQueryPeerType;
inlineQueryPeerTypeBotPM#e3b2d0c = InlineQueryPeerType;
```

## Used by

### Accepted by 1

[`messages.savePreparedInlineMessage`](../../method/messages.savePreparedInlineMessage/README.md)

### Contained in 3

[`inlineButtonTypeSwitchInline`](../../constructor/inlineButtonTypeSwitchInline/README.md) , [`messages.preparedInlineMessage`](../../constructor/messages.preparedInlineMessage/README.md) , [`updateBotInlineQuery`](../../constructor/updateBotInlineQuery/README.md)

## Layer history

* [Layer 122](../../layer/122/README.md) : Added
