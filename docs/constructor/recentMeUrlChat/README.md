[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / recentMeUrlChat

# recentMeUrlChat

Recent t.me link to a chat

```tl
recentMeUrlChat#b2da71d2 url:string chat_id:long = RecentMeUrl;
```

* ID : `#b2da71d2`
* Schema : API , Layer 233
* Added : [Layer 72](../../layer/72/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/recentMeUrlChat/](https://tl.liveproto.dev/constructor/recentMeUrlChat/)
* Telegram docs : [core.telegram.org/constructor/recentMeUrlChat](https://core.telegram.org/constructor/recentMeUrlChat)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | t.me URL |
| `chat_id` | `long` | Required | Chat ID |

## Type

[`RecentMeUrl`](../../type/RecentMeUrl/README.md)

Other constructors of this type : [`recentMeUrlUnknown`](../../constructor/recentMeUrlUnknown/README.md) , [`recentMeUrlUser`](../../constructor/recentMeUrlUser/README.md) , [`recentMeUrlChatInvite`](../../constructor/recentMeUrlChatInvite/README.md) , [`recentMeUrlStickerSet`](../../constructor/recentMeUrlStickerSet/README.md)

## Related

[`recentMeUrlChatInvite`](../../constructor/recentMeUrlChatInvite/README.md) , [`recentMeUrlUnknown`](../../constructor/recentMeUrlUnknown/README.md) , [`recentMeUrlUser`](../../constructor/recentMeUrlUser/README.md) , [`recentMeUrlStickerSet`](../../constructor/recentMeUrlStickerSet/README.md) , [`chat`](../../constructor/chat/README.md) , [`chatEmpty`](../../constructor/chatEmpty/README.md) , [`chatForbidden`](../../constructor/chatForbidden/README.md) , [`chatFull`](../../constructor/chatFull/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 72](../../layer/72/README.md) : Added
