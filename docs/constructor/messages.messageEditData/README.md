[Overview](../../README.md) / [Constructors](../../constructors.md) / [messages](../../constructors.md#messages) / messageEditData

# messages.messageEditData

Message edit data for media

```tl
messages.messageEditData#26b5dde6 flags:# caption:flags.0?true = messages.MessageEditData;
```

* ID : `#26b5dde6`
* Schema : API , Layer 233
* Added : [Layer 51](../../layer/51/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/messages.messageEditData/](https://tl.liveproto.dev/constructor/messages.messageEditData/)
* Telegram docs : [core.telegram.org/constructor/messages.messageEditData](https://core.telegram.org/constructor/messages.messageEditData)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `caption` | `true` | Flag `flags.0` | Media caption, if the specified media's caption can be edited |

## Type

[`messages.MessageEditData`](../../type/messages.MessageEditData/README.md)

## Related

[`messages.messages`](../../constructor/messages.messages/README.md) , [`messages.affectedMessages`](../../constructor/messages.affectedMessages/README.md) , [`messages.channelMessages`](../../constructor/messages.channelMessages/README.md) , [`messages.discussionMessage`](../../constructor/messages.discussionMessage/README.md) , [`messages.messagesSlice`](../../constructor/messages.messagesSlice/README.md) , [`messages.messageViews`](../../constructor/messages.messageViews/README.md) , [`messages.sponsoredMessages`](../../constructor/messages.sponsoredMessages/README.md) , [`messages.affectedFoundMessages`](../../constructor/messages.affectedFoundMessages/README.md)

## Layer history

* [Layer 51](../../layer/51/README.md) : Added
