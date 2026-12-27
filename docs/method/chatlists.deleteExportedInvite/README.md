[Overview](../../README.md) / [Methods](../../methods.md) / [chatlists](../../methods.md#chatlists) / deleteExportedInvite

# chatlists.deleteExportedInvite

Delete a previously created chat folder deep link

```tl
chatlists.deleteExportedInvite#719c5c5e chatlist:InputChatlist slug:string = Bool;
```

* ID : `#719c5c5e`
* Schema : API , Layer 233
* Added : [Layer 158](../../layer/158/README.md)
* LiveProto TL : [tl.liveproto.dev/method/chatlists.deleteExportedInvite/](https://tl.liveproto.dev/method/chatlists.deleteExportedInvite/)
* Telegram docs : [core.telegram.org/method/chatlists.deleteExportedInvite](https://core.telegram.org/method/chatlists.deleteExportedInvite)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `chatlist` | [`InputChatlist`](../../type/InputChatlist/README.md) | Required | The related folder |
| `slug` | `string` | Required | slug obtained from the chat folder deep link |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `FILTER_ID_INVALID` | The specified filter ID is invalid |
| 400 | `FILTER_NOT_SUPPORTED` | The specified filter cannot be used in this context |
| 400 | `INVITE_SLUG_EXPIRED` | The specified chat folder link has expired |
| 400 | `INVITE_SLUG_INVALID` | The specified invitation slug is invalid |

## Related

[`chatlists.editExportedInvite`](../../method/chatlists.editExportedInvite/README.md) , [`chatlists.getExportedInvites`](../../method/chatlists.getExportedInvites/README.md) , [`chatlists.checkChatlistInvite`](../../method/chatlists.checkChatlistInvite/README.md) , [`chatlists.exportChatlistInvite`](../../method/chatlists.exportChatlistInvite/README.md) , [`chatlists.joinChatlistInvite`](../../method/chatlists.joinChatlistInvite/README.md)

## Layer history

* [Layer 158](../../layer/158/README.md) : Added
