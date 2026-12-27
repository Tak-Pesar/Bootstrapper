[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channelAdminLogEvent

# channelAdminLogEvent

Admin log event

```tl
channelAdminLogEvent#1fad68cd id:long date:int user_id:long action:ChannelAdminLogEventAction = ChannelAdminLogEvent;
```

* ID : `#1fad68cd`
* Schema : API , Layer 233
* Added : [Layer 68](../../layer/68/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channelAdminLogEvent/](https://tl.liveproto.dev/constructor/channelAdminLogEvent/)
* Telegram docs : [core.telegram.org/constructor/channelAdminLogEvent](https://core.telegram.org/constructor/channelAdminLogEvent)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `id` | `long` | Required | Event ID |
| `date` | `int` | Required | Date |
| `user_id` | `long` | Required | User ID |
| `action` | [`ChannelAdminLogEventAction`](../../type/ChannelAdminLogEventAction/README.md) | Required | Action |

## Type

[`ChannelAdminLogEvent`](../../type/ChannelAdminLogEvent/README.md)

## Related

[`channelAdminLogEventsFilter`](../../constructor/channelAdminLogEventsFilter/README.md) , [`channelAdminLogEventActionChangeAbout`](../../constructor/channelAdminLogEventActionChangeAbout/README.md) , [`channelAdminLogEventActionChangeLocation`](../../constructor/channelAdminLogEventActionChangeLocation/README.md) , [`channelAdminLogEventActionChangePhoto`](../../constructor/channelAdminLogEventActionChangePhoto/README.md) , [`channelAdminLogEventActionChangeTitle`](../../constructor/channelAdminLogEventActionChangeTitle/README.md) , [`channelAdminLogEventActionChangeUsername`](../../constructor/channelAdminLogEventActionChangeUsername/README.md) , [`channelAdminLogEventActionChangeUsernames`](../../constructor/channelAdminLogEventActionChangeUsernames/README.md) , [`channelAdminLogEventActionChangeWallpaper`](../../constructor/channelAdminLogEventActionChangeWallpaper/README.md)

## Layer history

* [Layer 133](../../layer/133/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Added
