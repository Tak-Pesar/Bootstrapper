[Overview](../../README.md) / [Methods](../../methods.md) / [chatlists](../../methods.md#chatlists) / leaveChatlist

# chatlists.leaveChatlist

Delete a folder imported using a chat folder deep link

```tl
chatlists.leaveChatlist#74fae13a chatlist:InputChatlist peers:Vector<InputPeer> = Updates;
```

* ID : `#74fae13a`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/chatlists.leaveChatlist/](https://tl.liveproto.dev/method/chatlists.leaveChatlist/)
* Telegram docs : [core.telegram.org/method/chatlists.leaveChatlist](https://core.telegram.org/method/chatlists.leaveChatlist)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chatlist` | [`InputChatlist`](../../type/InputChatlist/README.md) | Required | Folder ID |
| `peers` | `Vector<`[`InputPeer`](../../type/InputPeer/README.md)`>` | Required | Also leave the specified channels and groups |

## Result

[`Updates`](../../type/Updates/README.md)

Constructors that can be returned : [`updatesTooLong`](../../constructor/updatesTooLong/README.md) , [`updateShortMessage`](../../constructor/updateShortMessage/README.md) , [`updateShortChatMessage`](../../constructor/updateShortChatMessage/README.md) , [`updateShort`](../../constructor/updateShort/README.md) , [`updatesCombined`](../../constructor/updatesCombined/README.md) , [`updates`](../../constructor/updates/README.md) , [`updateShortSentMessage`](../../constructor/updateShortSentMessage/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FILTER_ID_INVALID` | The specified filter ID is invalid |

## Related

[`chatlists.getLeaveChatlistSuggestions`](../../method/chatlists.getLeaveChatlistSuggestions/README.md) , [`chatlists.checkChatlistInvite`](../../method/chatlists.checkChatlistInvite/README.md) , [`chatlists.exportChatlistInvite`](../../method/chatlists.exportChatlistInvite/README.md) , [`chatlists.getChatlistUpdates`](../../method/chatlists.getChatlistUpdates/README.md) , [`chatlists.hideChatlistUpdates`](../../method/chatlists.hideChatlistUpdates/README.md) , [`chatlists.joinChatlistInvite`](../../method/chatlists.joinChatlistInvite/README.md) , [`chatlists.joinChatlistUpdates`](../../method/chatlists.joinChatlistUpdates/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
