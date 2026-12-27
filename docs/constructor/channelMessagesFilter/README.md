[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channelMessagesFilter

# channelMessagesFilter

Filter for getting only certain types of channel messages

```tl
channelMessagesFilter#cd77d957 flags:# exclude_new_messages:flags.1?true ranges:Vector<MessageRange> = ChannelMessagesFilter;
```

* ID : `#cd77d957`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channelMessagesFilter/](https://tl.liveproto.dev/constructor/channelMessagesFilter/)
* Telegram docs : [core.telegram.org/constructor/channelMessagesFilter](https://core.telegram.org/constructor/channelMessagesFilter)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `exclude_new_messages` | `true` | Flag `flags.1` | Whether to exclude new messages from the search |
| `ranges` | `Vector<`[`MessageRange`](../../type/MessageRange/README.md)`>` | Required | A range of messages to fetch |

## Type

[`ChannelMessagesFilter`](../../type/ChannelMessagesFilter/README.md)

Other constructors of this type : [`channelMessagesFilterEmpty`](../../constructor/channelMessagesFilterEmpty/README.md)

## Related

[`channelMessagesFilterEmpty`](../../constructor/channelMessagesFilterEmpty/README.md) , [`inputChannelFromMessage`](../../constructor/inputChannelFromMessage/README.md) , [`inputMessagesFilterContacts`](../../constructor/inputMessagesFilterContacts/README.md) , [`inputMessagesFilterDocument`](../../constructor/inputMessagesFilterDocument/README.md) , [`inputMessagesFilterEmpty`](../../constructor/inputMessagesFilterEmpty/README.md) , [`inputMessagesFilterGeo`](../../constructor/inputMessagesFilterGeo/README.md) , [`inputMessagesFilterGif`](../../constructor/inputMessagesFilterGif/README.md) , [`inputMessagesFilterMusic`](../../constructor/inputMessagesFilterMusic/README.md)

## Layer history

* [Layer 53](../../layer/53/README.md) : Changed
* [Layer 42](../../layer/42/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
