[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChannelMessagesFilter

# ChannelMessagesFilter

Filter for fetching only certain types of channel messages

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChannelMessagesFilter/](https://tl.liveproto.dev/type/ChannelMessagesFilter/)
* Telegram docs : [core.telegram.org/type/ChannelMessagesFilter](https://core.telegram.org/type/ChannelMessagesFilter)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`channelMessagesFilterEmpty`](../../constructor/channelMessagesFilterEmpty/README.md) | `#94d42ee7` | No filter |
| [`channelMessagesFilter`](../../constructor/channelMessagesFilter/README.md) | `#cd77d957` | Filter for getting only certain types of channel messages |

## Signature

```tl
channelMessagesFilterEmpty#94d42ee7 = ChannelMessagesFilter;
channelMessagesFilter#cd77d957 flags:# exclude_new_messages:flags.1?true ranges:Vector<MessageRange> = ChannelMessagesFilter;
```

## Used by

### Accepted by 1

[`updates.getChannelDifference`](../../method/updates.getChannelDifference/README.md)

## Layer history

* [Layer 38](../../layer/38/README.md) : Added
