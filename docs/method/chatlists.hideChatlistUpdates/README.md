[Overview](../../README.md) / [Methods](../../methods.md) / [chatlists](../../methods.md#chatlists) / hideChatlistUpdates

# chatlists.hideChatlistUpdates

Dismiss new pending peers recently added to a chat folder deep link

```tl
chatlists.hideChatlistUpdates#66e486fb chatlist:InputChatlist = Bool;
```

* ID : `#66e486fb`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/chatlists.hideChatlistUpdates/](https://tl.liveproto.dev/method/chatlists.hideChatlistUpdates/)
* Telegram docs : [core.telegram.org/method/chatlists.hideChatlistUpdates](https://core.telegram.org/method/chatlists.hideChatlistUpdates)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chatlist` | [`InputChatlist`](../../type/InputChatlist/README.md) | Required | The folder |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FILTER_ID_INVALID` | The specified filter ID is invalid |
| 400 | `FILTER_NOT_SUPPORTED` | The specified filter cannot be used in this context |

## Related

[`chatlists.getChatlistUpdates`](../../method/chatlists.getChatlistUpdates/README.md) , [`chatlists.joinChatlistUpdates`](../../method/chatlists.joinChatlistUpdates/README.md) , [`chatlists.leaveChatlist`](../../method/chatlists.leaveChatlist/README.md) , [`chatlists.checkChatlistInvite`](../../method/chatlists.checkChatlistInvite/README.md) , [`chatlists.exportChatlistInvite`](../../method/chatlists.exportChatlistInvite/README.md) , [`chatlists.joinChatlistInvite`](../../method/chatlists.joinChatlistInvite/README.md) , [`chatlists.getLeaveChatlistSuggestions`](../../method/chatlists.getLeaveChatlistSuggestions/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
