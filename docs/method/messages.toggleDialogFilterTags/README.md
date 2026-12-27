[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / toggleDialogFilterTags

# messages.toggleDialogFilterTags

Enable or disable folder tags

```tl
messages.toggleDialogFilterTags#fd2dda49 enabled:Bool = Bool;
```

* ID : `#fd2dda49`
* Schema : API , Layer 233
* Added : [Layer 176](../../layer/176/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.toggleDialogFilterTags/](https://tl.liveproto.dev/method/messages.toggleDialogFilterTags/)
* Telegram docs : [core.telegram.org/method/messages.toggleDialogFilterTags](https://core.telegram.org/method/messages.toggleDialogFilterTags)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `enabled` | [`Bool`](../../type/Bool/README.md) | Required | Enable or disable folder tags |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `PREMIUM_ACCOUNT_REQUIRED` | A premium account is required to execute this action |

## Related

[`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.updateDialogFilter`](../../method/messages.updateDialogFilter/README.md) , [`messages.getSuggestedDialogFilters`](../../method/messages.getSuggestedDialogFilters/README.md) , [`messages.updateDialogFiltersOrder`](../../method/messages.updateDialogFiltersOrder/README.md) , [`messages.toggleDialogPin`](../../method/messages.toggleDialogPin/README.md) , [`messages.toggleSavedDialogPin`](../../method/messages.toggleSavedDialogPin/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md)

## Layer history

* [Layer 176](../../layer/176/README.md) : Added
