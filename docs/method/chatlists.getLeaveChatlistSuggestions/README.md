[Overview](../../README.md) / [Methods](../../methods.md) / [chatlists](../../methods.md#chatlists) / getLeaveChatlistSuggestions

# chatlists.getLeaveChatlistSuggestions

Returns identifiers of pinned or always included chats from a chat folder imported using a chat folder deep link , which are suggested to be left when the chat folder is deleted

```tl
chatlists.getLeaveChatlistSuggestions#fdbcd714 chatlist:InputChatlist = Vector<Peer>;
```

* ID : `#fdbcd714`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/chatlists.getLeaveChatlistSuggestions/](https://tl.liveproto.dev/method/chatlists.getLeaveChatlistSuggestions/)
* Telegram docs : [core.telegram.org/method/chatlists.getLeaveChatlistSuggestions](https://core.telegram.org/method/chatlists.getLeaveChatlistSuggestions)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chatlist` | [`InputChatlist`](../../type/InputChatlist/README.md) | Required | Folder ID |

## Result

`Vector<`[`Peer`](../../type/Peer/README.md)`>`

Constructors that can be returned : [`peerUser`](../../constructor/peerUser/README.md) , [`peerChat`](../../constructor/peerChat/README.md) , [`peerChannel`](../../constructor/peerChannel/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FILTER_ID_INVALID` | The specified filter ID is invalid |
| 400 | `FILTER_NOT_SUPPORTED` | The specified filter cannot be used in this context |

## Related

[`chatlists.leaveChatlist`](../../method/chatlists.leaveChatlist/README.md) , [`chatlists.getChatlistUpdates`](../../method/chatlists.getChatlistUpdates/README.md) , [`chatlists.checkChatlistInvite`](../../method/chatlists.checkChatlistInvite/README.md) , [`chatlists.exportChatlistInvite`](../../method/chatlists.exportChatlistInvite/README.md) , [`chatlists.hideChatlistUpdates`](../../method/chatlists.hideChatlistUpdates/README.md) , [`chatlists.joinChatlistInvite`](../../method/chatlists.joinChatlistInvite/README.md) , [`chatlists.joinChatlistUpdates`](../../method/chatlists.joinChatlistUpdates/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
