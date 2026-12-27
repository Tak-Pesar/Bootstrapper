[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / updateDialogFilter

# messages.updateDialogFilter

Update folder

```tl
messages.updateDialogFilter#1ad4a04a flags:# id:int filter:flags.0?DialogFilter = Bool;
```

* ID : `#1ad4a04a`
* Schema : API , Layer 233
* Added : [Layer 111](../../layer/111/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.updateDialogFilter/](https://tl.liveproto.dev/method/messages.updateDialogFilter/)
* Telegram docs : [core.telegram.org/method/messages.updateDialogFilter](https://core.telegram.org/method/messages.updateDialogFilter)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `id` | `int` | Required | Folder ID |
| `filter` | [`DialogFilter`](../../type/DialogFilter/README.md) | Optional `flags.0` | Folder info |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 400 | `CHATLIST_EXCLUDE_INVALID` | The specified exclude\_peers are invalid |
| 400 | `CHAT_ID_INVALID` | The provided chat id is invalid |
| 400 | `FILTER_ID_INVALID` | The specified filter ID is invalid |
| 400 | `FILTER_INCLUDE_EMPTY` | The include\_peers vector of the filter is empty |
| 400 | `FILTER_TITLE_EMPTY` | The title field of the filter is empty |
| 400 | `MESSAGE_TOO_LONG` | The provided message is too long |
| 400 | `MSG_ID_INVALID` | Invalid message ID provided |
| 400 | `PEER_ID_INVALID` | The provided peer id is invalid |

## Related

[`messages.updateDialogFiltersOrder`](../../method/messages.updateDialogFiltersOrder/README.md) , [`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.getSuggestedDialogFilters`](../../method/messages.getSuggestedDialogFilters/README.md) , [`messages.toggleDialogFilterTags`](../../method/messages.toggleDialogFilterTags/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md)

## Layer history

* [Layer 111](../../layer/111/README.md) : Added
