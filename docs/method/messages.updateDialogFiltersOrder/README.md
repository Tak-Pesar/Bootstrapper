[Overview](../../README.md) / [Methods](../../methods.md) / [messages](../../methods.md#messages) / updateDialogFiltersOrder

# messages.updateDialogFiltersOrder

Reorder folders

```tl
messages.updateDialogFiltersOrder#c563c1e4 order:Vector<int> = Bool;
```

* ID : `#c563c1e4`
* Schema : API , Layer 233
* Added : [Layer 111](../../layer/111/README.md)
* LiveProto TL : [tl.liveproto.dev/method/messages.updateDialogFiltersOrder/](https://tl.liveproto.dev/method/messages.updateDialogFiltersOrder/)
* Telegram docs : [core.telegram.org/method/messages.updateDialogFiltersOrder](https://core.telegram.org/method/messages.updateDialogFiltersOrder)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `order` | `Vector<int>` | Required | New folder order |

## Result

[`Bool`](../../type/Bool/README.md)

Constructors that can be returned : [`boolFalse`](../../constructor/boolFalse/README.md) , [`boolTrue`](../../constructor/boolTrue/README.md)

## Related

[`messages.updateDialogFilter`](../../method/messages.updateDialogFilter/README.md) , [`messages.getDialogFilters`](../../method/messages.getDialogFilters/README.md) , [`messages.getSuggestedDialogFilters`](../../method/messages.getSuggestedDialogFilters/README.md) , [`messages.toggleDialogFilterTags`](../../method/messages.toggleDialogFilterTags/README.md) , [`messages.getDialogs`](../../method/messages.getDialogs/README.md) , [`messages.getPeerDialogs`](../../method/messages.getPeerDialogs/README.md) , [`messages.getPinnedDialogs`](../../method/messages.getPinnedDialogs/README.md) , [`messages.getSavedDialogs`](../../method/messages.getSavedDialogs/README.md)

## Layer history

* [Layer 111](../../layer/111/README.md) : Added
