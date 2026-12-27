[Overview](../../README.md) / [Types](../../types.md) / [global](../../types.md#global) / ChannelAdminLogEventsFilter

# ChannelAdminLogEventsFilter

Filter for fetching events in the channel admin log

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/ChannelAdminLogEventsFilter/](https://tl.liveproto.dev/type/ChannelAdminLogEventsFilter/)
* Telegram docs : [core.telegram.org/type/ChannelAdminLogEventsFilter](https://core.telegram.org/type/ChannelAdminLogEventsFilter)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`channelAdminLogEventsFilter`](../../constructor/channelAdminLogEventsFilter/README.md) | `#ea107ae4` | Filter only certain admin log events |

## Signature

```tl
channelAdminLogEventsFilter#ea107ae4 flags:# join:flags.0?true leave:flags.1?true invite:flags.2?true ban:flags.3?true unban:flags.4?true kick:flags.5?true unkick:flags.6?true promote:flags.7?true demote:flags.8?true info:flags.9?true settings:flags.10?true pinned:flags.11?true edit:flags.12?true delete:flags.13?true group_call:flags.14?true invites:flags.15?true send:flags.16?true forums:flags.17?true sub_extend:flags.18?true edit_rank:flags.19?true = ChannelAdminLogEventsFilter;
```

## Used by

### Accepted by 1

[`channels.getAdminLog`](../../method/channels.getAdminLog/README.md)

## Layer history

* [Layer 68](../../layer/68/README.md) : Added
