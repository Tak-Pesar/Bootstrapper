[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / setChatAvailableReactions

# messages.setChatAvailableReactions

Change the set of message reactions that can be used in a certain group, supergroup or channel

```tl
messages.setChatAvailableReactions#864b2581 flags:# peer:InputPeer available_reactions:ChatReactions reactions_limit:flags.0?int paid_enabled:flags.1?Bool = Updates;
```

* ID : `#864b2581`
* Schema : API , Layer 233
* Added : [Layer 136](../../layer/136/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.setChatAvailableReactions/](https://tl.liveproto.dev/method/messages.setChatAvailableReactions/)
* Telegram docs : [core.telegram.org/method/messages.setChatAvailableReactions](https://core.telegram.org/method/messages.setChatAvailableReactions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `peer` | [`InputPeer`](../../type/InputPeer/README.md) | Required | Group where to apply changes |
| `available_reactions` | [`ChatReactions`](../../type/ChatReactions/README.md) | Required | Allowed reaction emojis |
| `reactions_limit` | `int` | Optional `flags.0` | This flag may be used to impose a custom limit of unique reactions (i.e. a customizable version of appConfig.reactions\_uniq\_max); this field and the other info set by the method will then be available to users in [channelFull](../../constructor/channelFull/README.md) and [chatFull](../../constructor/chatFull/README.md). If this flag is not set, the previously configured reactions\_limit will not be altered |
| `paid_enabled` | [`Bool`](../../type/Bool/README.md) | Optional `flags.1` | If this flag is set and a Bool is passed, the method will enable or disable paid message reactions . If this flag is not set, the previously stored setting will not be changed |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHAT_ADMIN_REQUIRED` | You must be an admin in this chat to do this |
| 400 | `CHAT_NOT_MODIFIED` | No changes were made to chat information because the new information you passed is identical to the current information |
| 400 | `DOCUMENT_INVALID` | The specified document is invalid |
| 400 | `LIMIT_PER_POST_INVALID` | The specified reactions\_limit value is invalid |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |
| 400 | `REACTION_INVALID` | The specified reaction is invalid |

## Related

[`messages.getAvailableReactions`](../../method/messages.getAvailableReactions/README.md) , [`messages.setChatTheme`](../../method/messages.setChatTheme/README.md) , [`messages.setDefaultReaction`](../../method/messages.setDefaultReaction/README.md) , [`messages.setChatWallPaper`](../../method/messages.setChatWallPaper/README.md) , [`messages.setBotGuestChatResult`](../../method/messages.setBotGuestChatResult/README.md) , [`messages.createChat`](../../method/messages.createChat/README.md) , [`messages.deleteChat`](../../method/messages.deleteChat/README.md) , [`messages.getChats`](../../method/messages.getChats/README.md)

## Layer history

* [Layer 186](../../layer/186/README.md) : Changed
* [Layer 178](../../layer/178/README.md) : Changed
* [Layer 145](../../layer/145/README.md) : Changed
* [Layer 136](../../layer/136/README.md) : Added
