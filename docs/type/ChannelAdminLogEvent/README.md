[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChannelAdminLogEvent

# ChannelAdminLogEvent

An event in a channel admin log

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChannelAdminLogEvent/](https://tl.liveproto.dev/type/ChannelAdminLogEvent/)
* Telegram docs : [core.telegram.org/type/ChannelAdminLogEvent](https://core.telegram.org/type/ChannelAdminLogEvent)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`channelAdminLogEvent`](../../constructor/channelAdminLogEvent/README.md) | `#1fad68cd` | Admin log event |

## Signature

```tl
channelAdminLogEvent#1fad68cd id:long date:int user_id:long action:ChannelAdminLogEventAction = ChannelAdminLogEvent;
```

## Used by

### Contained in 1

[`channels.adminLogResults`](../../constructor/channels.adminLogResults/README.md)

## Layer history

* [Layer 68](../../layer/68/README.md) : Added
