[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / channelAdminLogEventsFilter

# channelAdminLogEventsFilter

Filter only certain admin log events

```tl
channelAdminLogEventsFilter#ea107ae4 flags:# join:flags.0?true leave:flags.1?true invite:flags.2?true ban:flags.3?true unban:flags.4?true kick:flags.5?true unkick:flags.6?true promote:flags.7?true demote:flags.8?true info:flags.9?true settings:flags.10?true pinned:flags.11?true edit:flags.12?true delete:flags.13?true group_call:flags.14?true invites:flags.15?true send:flags.16?true forums:flags.17?true sub_extend:flags.18?true edit_rank:flags.19?true = ChannelAdminLogEventsFilter;
```

* ID : `#ea107ae4`
* Schema : API , Layer 233
* Added : [Layer 68](../../layer/68/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/channelAdminLogEventsFilter/](https://tl.liveproto.dev/constructor/channelAdminLogEventsFilter/)
* Telegram docs : [core.telegram.org/constructor/channelAdminLogEventsFilter](https://core.telegram.org/constructor/channelAdminLogEventsFilter)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `join` | `true` | Flag `flags.0` | Join events, including joins using invite links and join requests |
| `leave` | `true` | Flag `flags.1` | Leave events |
| `invite` | `true` | Flag `flags.2` | Invite events |
| `ban` | `true` | Flag `flags.3` | Ban events |
| `unban` | `true` | Flag `flags.4` | Unban events |
| `kick` | `true` | Flag `flags.5` | Kick events |
| `unkick` | `true` | Flag `flags.6` | Unkick events |
| `promote` | `true` | Flag `flags.7` | Admin promotion events |
| `demote` | `true` | Flag `flags.8` | Admin demotion events |
| `info` | `true` | Flag `flags.9` | Info change events (when about, linked chat, location, photo, stickerset, title or username, slowmode, history TTL settings of a channel gets modified) |
| `settings` | `true` | Flag `flags.10` | Settings change events (invites, hidden prehistory, signatures, default banned rights, forum toggle events) |
| `pinned` | `true` | Flag `flags.11` | Message pin events |
| `edit` | `true` | Flag `flags.12` | Message edit events |
| `delete` | `true` | Flag `flags.13` | Message deletion events |
| `group_call` | `true` | Flag `flags.14` | Group call events |
| `invites` | `true` | Flag `flags.15` | Invite events |
| `send` | `true` | Flag `flags.16` | A message was posted in a channel |
| `forums` | `true` | Flag `flags.17` | Forum-related events |
| `sub_extend` | `true` | Flag `flags.18` | Telegram Star subscription extension events |
| `edit_rank` | `true` | Flag `flags.19` | Events where a participant's custom tag (rank) was changed ([channelAdminLogEventActionParticipantEditRank](../../constructor/channelAdminLogEventActionParticipantEditRank/README.md)) |

## Type

[`ChannelAdminLogEventsFilter`](../../type/ChannelAdminLogEventsFilter/README.md)

## Related

[`channelAdminLogEvent`](../../constructor/channelAdminLogEvent/README.md) , [`channelAdminLogEventActionChangeAbout`](../../constructor/channelAdminLogEventActionChangeAbout/README.md) , [`channelAdminLogEventActionChangeLocation`](../../constructor/channelAdminLogEventActionChangeLocation/README.md) , [`channelAdminLogEventActionChangePhoto`](../../constructor/channelAdminLogEventActionChangePhoto/README.md) , [`channelAdminLogEventActionChangeTitle`](../../constructor/channelAdminLogEventActionChangeTitle/README.md) , [`channelAdminLogEventActionChangeUsername`](../../constructor/channelAdminLogEventActionChangeUsername/README.md) , [`channelAdminLogEventActionChangeUsernames`](../../constructor/channelAdminLogEventActionChangeUsernames/README.md) , [`channelAdminLogEventActionChangeWallpaper`](../../constructor/channelAdminLogEventActionChangeWallpaper/README.md)

## Layer history

* [Layer 223](../../layer/223/README.md) : Changed
* [Layer 187](../../layer/187/README.md) : Changed
* [Layer 148](../../layer/148/README.md) : Changed
* [Layer 135](../../layer/135/README.md) : Changed
* [Layer 124](../../layer/124/README.md) : Changed
* [Layer 122](../../layer/122/README.md) : Changed
* [Layer 68](../../layer/68/README.md) : Added
