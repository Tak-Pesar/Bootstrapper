[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / recentMeUrlChatInvite

# recentMeUrlChatInvite

Recent t.me invite link to a chat

```tl
recentMeUrlChatInvite#eb49081d url:string chat_invite:ChatInvite = RecentMeUrl;
```

* ID : `#eb49081d`
* Schema : API , Layer 233
* Added : [Layer 72](../../layer/72/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/recentMeUrlChatInvite/](https://tl.liveproto.dev/constructor/recentMeUrlChatInvite/)
* Telegram docs : [core.telegram.org/constructor/recentMeUrlChatInvite](https://core.telegram.org/constructor/recentMeUrlChatInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `url` | `string` | Required | t.me URL |
| `chat_invite` | [`ChatInvite`](../../type/ChatInvite/README.md) | Required | Chat invitation |

## Type

[`RecentMeUrl`](../../type/RecentMeUrl/README.md)

Other constructors of this type : [`recentMeUrlUnknown`](../../constructor/recentMeUrlUnknown/README.md) , [`recentMeUrlUser`](../../constructor/recentMeUrlUser/README.md) , [`recentMeUrlChat`](../../constructor/recentMeUrlChat/README.md) , [`recentMeUrlStickerSet`](../../constructor/recentMeUrlStickerSet/README.md)

## Related

[`recentMeUrlChat`](../../constructor/recentMeUrlChat/README.md) , [`recentMeUrlUnknown`](../../constructor/recentMeUrlUnknown/README.md) , [`recentMeUrlUser`](../../constructor/recentMeUrlUser/README.md) , [`recentMeUrlStickerSet`](../../constructor/recentMeUrlStickerSet/README.md) , [`chatInvite`](../../constructor/chatInvite/README.md) , [`chatInviteAlready`](../../constructor/chatInviteAlready/README.md) , [`chatInviteExported`](../../constructor/chatInviteExported/README.md) , [`chatInviteImporter`](../../constructor/chatInviteImporter/README.md)

## Layer history

* [Layer 72](../../layer/72/README.md) : Added
