[Overview](../../README.md) / [Methods](../../methods.md) / [chatlists](../../methods.md#chatlists) / getChatlistUpdates

# chatlists.getChatlistUpdates

Fetch new chats associated with an imported chat folder deep link . Must be invoked at most every chatlist\_update\_period seconds (as per the related client configuration parameter )

```tl
chatlists.getChatlistUpdates#89419521 chatlist:InputChatlist = chatlists.ChatlistUpdates;
```

* ID : `#89419521`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/chatlists.getChatlistUpdates/](https://tl.liveproto.dev/method/chatlists.getChatlistUpdates/)
* Telegram docs : [core.telegram.org/method/chatlists.getChatlistUpdates](https://core.telegram.org/method/chatlists.getChatlistUpdates)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chatlist` | [`InputChatlist`](../../type/InputChatlist/README.md) | Required | The folder |

## Result

[`chatlists.ChatlistUpdates`](../../type/chatlists.ChatlistUpdates/README.md)

Constructors that can be returned : [`chatlists.chatlistUpdates`](../../constructor/chatlists.chatlistUpdates/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FILTER_ID_INVALID` | The specified filter ID is invalid |
| 400 | `FILTER_NOT_SUPPORTED` | The specified filter cannot be used in this context |
| 400 | `INPUT_CHATLIST_INVALID` | The specified folder is invalid |

## Related

[`chatlists.hideChatlistUpdates`](../../method/chatlists.hideChatlistUpdates/README.md) , [`chatlists.joinChatlistUpdates`](../../method/chatlists.joinChatlistUpdates/README.md) , [`chatlists.getLeaveChatlistSuggestions`](../../method/chatlists.getLeaveChatlistSuggestions/README.md) , [`chatlists.leaveChatlist`](../../method/chatlists.leaveChatlist/README.md) , [`chatlists.checkChatlistInvite`](../../method/chatlists.checkChatlistInvite/README.md) , [`chatlists.exportChatlistInvite`](../../method/chatlists.exportChatlistInvite/README.md) , [`chatlists.joinChatlistInvite`](../../method/chatlists.joinChatlistInvite/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
