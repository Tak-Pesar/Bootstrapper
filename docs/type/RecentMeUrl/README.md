[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / RecentMeUrl

# RecentMeUrl

Recent t.me urls

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/RecentMeUrl/](https://tl.liveproto.dev/type/RecentMeUrl/)
* Telegram docs : [core.telegram.org/type/RecentMeUrl](https://core.telegram.org/type/RecentMeUrl)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`recentMeUrlUnknown`](../../constructor/recentMeUrlUnknown/README.md) | `#46e1d13d` | Unknown t.me url |
| [`recentMeUrlUser`](../../constructor/recentMeUrlUser/README.md) | `#b92c09e2` | Recent t.me link to a user |
| [`recentMeUrlChat`](../../constructor/recentMeUrlChat/README.md) | `#b2da71d2` | Recent t.me link to a chat |
| [`recentMeUrlChatInvite`](../../constructor/recentMeUrlChatInvite/README.md) | `#eb49081d` | Recent t.me invite link to a chat |
| [`recentMeUrlStickerSet`](../../constructor/recentMeUrlStickerSet/README.md) | `#bc0a57dc` | Recent t.me stickerset installation URL |

## Signature

```tl
recentMeUrlUnknown#46e1d13d url:string = RecentMeUrl;
recentMeUrlUser#b92c09e2 url:string user_id:long = RecentMeUrl;
recentMeUrlChat#b2da71d2 url:string chat_id:long = RecentMeUrl;
recentMeUrlChatInvite#eb49081d url:string chat_invite:ChatInvite = RecentMeUrl;
recentMeUrlStickerSet#bc0a57dc url:string set:StickerSetCovered = RecentMeUrl;
```

## Used by

### Contained in 1

[`help.recentMeUrls`](../../constructor/help.recentMeUrls/README.md)

## Layer history

* [Layer 72](../../layer/72/README.md) : Added
