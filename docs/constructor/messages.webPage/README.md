[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / webPage

# messages.webPage

Represents an Instant View webpage

```tl
messages.webPage#fd5e12bd webpage:WebPage chats:Vector<Chat> users:Vector<User> = messages.WebPage;
```

* ID : `#fd5e12bd`
* Schema : API , Layer 233
* Added : [Layer 165](../../layer/165/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.webPage/](https://tl.liveproto.dev/constructor/messages.webPage/)
* Telegram docs : [core.telegram.org/constructor/messages.webPage](https://core.telegram.org/constructor/messages.webPage)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `webpage` | [`WebPage`](../../type/WebPage/README.md) | Required | The instant view webpage |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in the webpage |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in the webpage |

## Type

[`messages.WebPage`](../../type/messages.WebPage/README.md)

## Related

[`messages.webPagePreview`](../../constructor/messages.webPagePreview/README.md) , [`messages.chatInviteJoinResultWebView`](../../constructor/messages.chatInviteJoinResultWebView/README.md)

## Layer history

* [Layer 165](../../layer/165/README.md) : Added
