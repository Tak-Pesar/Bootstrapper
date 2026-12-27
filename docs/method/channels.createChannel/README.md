[Overview](../../README.md) / [Methods](../../methods.md) / [channels](../../methods.md#channels) / createChannel

# channels.createChannel

Create a supergroup/channel

```tl
channels.createChannel#91006707 flags:# broadcast:flags.0?true megagroup:flags.1?true for_import:flags.3?true forum:flags.5?true title:string about:string geo_point:flags.2?InputGeoPoint address:flags.2?string ttl_period:flags.4?int = Updates;
```

* ID : `#91006707`
* Schema : API , Layer 233
* Added : [Layer 38](../../layer/38/README.md)
* LiveProto TL : [tl.liveproto.dev/method/channels.createChannel/](https://tl.liveproto.dev/method/channels.createChannel/)
* Telegram docs : [core.telegram.org/method/channels.createChannel](https://core.telegram.org/method/channels.createChannel)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `broadcast` | `true` | Flag `flags.0` | Whether to create a channel |
| `megagroup` | `true` | Flag `flags.1` | Whether to create a supergroup |
| `for_import` | `true` | Flag `flags.3` | Whether the supergroup is being created to import messages from a foreign chat service using [messages.initHistoryImport](../../method/messages.initHistoryImport/README.md) |
| `forum` | `true` | Flag `flags.5` | Whether to create a forum |
| `title` | `string` | Required | Channel title |
| `about` | `string` | Required | Channel description |
| `geo_point` | [`InputGeoPoint`](../../type/InputGeoPoint/README.md) | Optional `flags.2` | Geogroup location, see here for more info on geogroups |
| `address` | `string` | Optional `flags.2` | Geogroup address, see here for more info on geogroups |
| `ttl_period` | `int` | Optional `flags.4` | Time-to-live of all messages that will be sent in the supergroup: once message.date+message.ttl\_period === time(), the message will be deleted on the server, and must be deleted locally as well. You can use [messages.setDefaultHistoryTTL](../../method/messages.setDefaultHistoryTTL/README.md) to edit this value later |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `ADDRESS_INVALID` | The specified geopoint address is invalid |
| 400 | `CHANNELS_ADMIN_LOCATED_TOO_MUCH` | The user has reached the limit of public geogroups |
| 400 | `CHANNELS_TOO_MUCH` | You have joined too many channels/supergroups |
| 400 | `CHAT_ABOUT_TOO_LONG` | Chat about too long |
| 500 | `CHAT_INVALID` | Invalid chat |
| 400 | `CHAT_TITLE_EMPTY` | No chat title provided |
| 400 | `TTL_PERIOD_INVALID` | The specified TTL period is invalid |
| 406 | `USER_RESTRICTED` | You're spamreported, you can't create channels or chats |

## Related

[`channels.deleteChannel`](../../method/channels.deleteChannel/README.md) , [`channels.getChannels`](../../method/channels.getChannels/README.md) , [`channels.joinChannel`](../../method/channels.joinChannel/README.md) , [`channels.leaveChannel`](../../method/channels.leaveChannel/README.md) , [`channels.getChannelRecommendations`](../../method/channels.getChannelRecommendations/README.md) , [`channels.getFullChannel`](../../method/channels.getFullChannel/README.md) , [`channels.getInactiveChannels`](../../method/channels.getInactiveChannels/README.md) , [`channels.getLeftChannels`](../../method/channels.getLeftChannels/README.md)

## Layer history

* [Layer 152](../../layer/152/README.md) : Changed
* [Layer 150](../../layer/150/README.md) : Changed
* [Layer 123](../../layer/123/README.md) : Changed
* [Layer 102](../../layer/102/README.md) : Changed
* [Layer 41](../../layer/41/README.md) : Changed
* [Layer 40](../../layer/40/README.md) : Changed
* [Layer 38](../../layer/38/README.md) : Added
