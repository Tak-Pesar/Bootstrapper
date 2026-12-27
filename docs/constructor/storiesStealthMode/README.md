[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / storiesStealthMode

# storiesStealthMode

Information about the current stealth mode session

```tl
storiesStealthMode#712e27fd flags:# active_until_date:flags.0?int cooldown_until_date:flags.1?int = StoriesStealthMode;
```

* ID : `#712e27fd`
* Schema : API , Layer 233
* Added : [Layer 161](../../layer/161/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/storiesStealthMode/](https://tl.liveproto.dev/constructor/storiesStealthMode/)
* Telegram docs : [core.telegram.org/constructor/storiesStealthMode](https://core.telegram.org/constructor/storiesStealthMode)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field | Flags, see TL conditional fields |
| `active_until_date` | `int` | Optional `flags.0` | The date up to which stealth mode will be active |
| `cooldown_until_date` | `int` | Optional `flags.1` | The date starting from which the user will be allowed to re-enable stealth mode again |

## Type

[`StoriesStealthMode`](../../type/StoriesStealthMode/README.md)

## Related

[`updateStoriesStealthMode`](../../constructor/updateStoriesStealthMode/README.md) , [`peerStories`](../../constructor/peerStories/README.md) , [`updateReadStories`](../../constructor/updateReadStories/README.md) , [`channelAdminLogEventActionToggleSlowMode`](../../constructor/channelAdminLogEventActionToggleSlowMode/README.md)

## Layer history

* [Layer 161](../../layer/161/README.md) : Added
