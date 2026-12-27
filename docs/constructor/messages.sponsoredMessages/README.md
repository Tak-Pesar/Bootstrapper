[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / sponsoredMessages

# messages.sponsoredMessages

A set of sponsored messages associated to a channel

```tl
messages.sponsoredMessages#ffda656d flags:# posts_between:flags.0?int start_delay:flags.1?int between_delay:flags.2?int messages:Vector<SponsoredMessage> chats:Vector<Chat> users:Vector<User> = messages.SponsoredMessages;
```

* ID : `#ffda656d`
* Schema : API , Layer 233
* Added : [Layer 132](../../layer/132/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.sponsoredMessages/](https://tl.liveproto.dev/constructor/messages.sponsoredMessages/)
* Telegram docs : [core.telegram.org/constructor/messages.sponsoredMessages](https://core.telegram.org/constructor/messages.sponsoredMessages)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `posts_between` | `int` | Optional `flags.0` | If set, specifies the minimum number of messages between shown sponsored messages; otherwise, only one sponsored message must be shown after all ordinary messages |
| `start_delay` | `int` | Optional `flags.1` | For sponsored messages to show on channel videos , the number of seconds to wait before showing the first ad |
| `between_delay` | `int` | Optional `flags.2` | For sponsored messages to show on channel videos , the number of seconds to wait after the previous ad is hidden, before showing the next ad |
| `messages` | `Vector<`[`SponsoredMessage`](../../type/SponsoredMessage/README.md)`>` | Required | Sponsored messages |
| `chats` | `Vector<`[`Chat`](../../type/Chat/README.md)`>` | Required | Chats mentioned in the sponsored messages |
| `users` | `Vector<`[`User`](../../type/User/README.md)`>` | Required | Users mentioned in the sponsored messages |

## Type

[`messages.SponsoredMessages`](../../type/messages.SponsoredMessages/README.md)

Other constructors of this type : [`messages.sponsoredMessagesEmpty`](../../constructor/messages.sponsoredMessagesEmpty/README.md)

## Related

[`messages.sponsoredMessagesEmpty`](../../constructor/messages.sponsoredMessagesEmpty/README.md) , [`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.messageViews`](../../constructor/messages.messageViews/README.md) , [`messages.affectedFoundMessages`](../../constructor/messages.affectedFoundMessages/README.md)

## Layer history

* [Layer 236](../../layer/236/README.md) : Changed
* [Layer 205](../../layer/205/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 132](../../layer/132/README.md) : Added
