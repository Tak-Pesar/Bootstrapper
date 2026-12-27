[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / getAdminedPublicChannels

# channels.getAdminedPublicChannels

Get channels/supergroups/geogroups we're admin in. Usually called when the user exceeds the limit for owned public channels/supergroups/geogroups, and the user is given the choice to remove one of his channels/supergroups/geogroups

```tl
channels.getAdminedPublicChannels#f8b036af flags:# by_location:flags.0?true check_limit:flags.1?true for_personal:flags.2?true for_community_peer:flags.3?true = messages.Chats;
```

* ID : `#f8b036af`
* Schema : API , Layer 233
* Added : [Layer 55](../../layer/55/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.getAdminedPublicChannels/](https://tl.liveproto.dev/method/channels.getAdminedPublicChannels/)
* Telegram docs : [core.telegram.org/method/channels.getAdminedPublicChannels](https://core.telegram.org/method/channels.getAdminedPublicChannels)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `by_location` | `true` | Flag `flags.0` | Get geogroups |
| `check_limit` | `true` | Flag `flags.1` | If set and the user has reached the limit of owned public channels/supergroups/geogroups, instead of returning the channel list one of the specified errors will be returned.Useful to check if a new public channel can indeed be created, even before asking the user to enter a channel username to use in [channels.checkUsername](../../method/channels.checkUsername/README.md)/[channels.updateUsername](../../method/channels.updateUsername/README.md) |
| `for_personal` | `true` | Flag `flags.2` | Set this flag to only fetch the full list of channels that may be passed to [account.updatePersonalChannel](../../method/account.updatePersonalChannel/README.md) to display them on our profile page |
| `for_community_peer` | `true` | Flag `flags.3` |  |

## Result

[`messages.Chats`](../../type/messages.Chats/README.md)

Constructors that can be returned : [`messages.chats`](../../constructor/messages.chats/README.md) , [`messages.chatsSlice`](../../constructor/messages.chatsSlice/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHANNELS_ADMIN_LOCATED_TOO_MUCH` | The user has reached the limit of public geogroups |
| 400 | `CHANNELS_ADMIN_PUBLIC_TOO_MUCH` | You're admin of too many public channels, make some channels private to change the username of this channel |

## Related

[`channels.getChannels`](../../method/channels.getChannels/README.md) , [`channels.getChannelRecommendations`](../../method/channels.getChannelRecommendations/README.md) , [`channels.getFullChannel`](../../method/channels.getFullChannel/README.md) , [`channels.getInactiveChannels`](../../method/channels.getInactiveChannels/README.md) , [`channels.getLeftChannels`](../../method/channels.getLeftChannels/README.md) , [`channels.createChannel`](../../method/channels.createChannel/README.md) , [`channels.deleteChannel`](../../method/channels.deleteChannel/README.md) , [`channels.joinChannel`](../../method/channels.joinChannel/README.md)

## Layer history

* [Layer 228](../../layer/228/README.md) : Changed
* [Layer 177](../../layer/177/README.md) : Changed
* [Layer 102](../../layer/102/README.md) : Changed
* [Layer 55](../../layer/55/README.md) : Added
