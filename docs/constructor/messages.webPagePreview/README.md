[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / webPagePreview

# messages.webPagePreview

Represents a webpage preview

```tl
messages.webPagePreview#8c9a88ac media:MessageMedia chats:Vector<Chat> users:Vector<User> = messages.WebPagePreview;
```

* ID : `#8c9a88ac`
* Schema : API , Layer 233
* Added : [Layer 197](../../layer/197/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.webPagePreview/](https://tl.liveproto.dev/constructor/messages.webPagePreview/)
* Telegram docs : [core.telegram.org/constructor/messages.webPagePreview](https://core.telegram.org/constructor/messages.webPagePreview)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `media` | [`MessageMedia`](../../type/MessageMedia/README.md) | Required | The [messageMediaWebPage](../../constructor/messageMediaWebPage/README.md) or a [messageMediaEmpty](../../constructor/messageMediaEmpty/README.md) if there is no preview |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in the gift field |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned within the media object |

## Type

[`messages.WebPagePreview`](../../type/messages.WebPagePreview/README.md)

## Related

[`messages.webPage`](../../constructor/messages.webPage/README.md) , [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md)

## Layer history

* [Layer 213](../../layer/213/README.md) : Changed
* [Layer 197](../../layer/197/README.md) : Added
