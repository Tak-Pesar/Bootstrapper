[Overview](../../README.md) / [Methods](../../methods.md) / [chatlists](../../methods.md#chatlists) / joinChatlistUpdates

# chatlists.joinChatlistUpdates

Join channels and supergroups recently added to a chat folder deep link

```tl
chatlists.joinChatlistUpdates#e089f8f5 chatlist:InputChatlist peers:Vector<InputPeer> = Updates;
```

* ID : `#e089f8f5`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/chatlists.joinChatlistUpdates/](https://tl.liveproto.dev/method/chatlists.joinChatlistUpdates/)
* Telegram docs : [core.telegram.org/method/chatlists.joinChatlistUpdates](https://core.telegram.org/method/chatlists.joinChatlistUpdates)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chatlist` | [`InputChatlist`](../../type/InputChatlist/README.md) | Required | The folder |
| `peers` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | List of new chats to join, fetched using [chatlists.getChatlistUpdates](../../method/chatlists.getChatlistUpdates/README.md) and filtered as specified in the documentation |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FILTER_ID_INVALID` | The specified filter ID is invalid |
| 400 | `FILTER_INCLUDE_EMPTY` | The include\_peers vector of the filter is empty |

## Related

[`chatlists.getChatlistUpdates`](../../method/chatlists.getChatlistUpdates/README.md) , [`chatlists.hideChatlistUpdates`](../../method/chatlists.hideChatlistUpdates/README.md) , [`chatlists.joinChatlistInvite`](../../method/chatlists.joinChatlistInvite/README.md) , [`chatlists.leaveChatlist`](../../method/chatlists.leaveChatlist/README.md) , [`chatlists.checkChatlistInvite`](../../method/chatlists.checkChatlistInvite/README.md) , [`chatlists.exportChatlistInvite`](../../method/chatlists.exportChatlistInvite/README.md) , [`chatlists.getLeaveChatlistSuggestions`](../../method/chatlists.getLeaveChatlistSuggestions/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
