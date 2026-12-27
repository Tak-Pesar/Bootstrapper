[Overview](../../README.md) / [Methods](../../methods.md) / [smsjobs](../../methods.md#smsjobs) / isEligibleToJoin

# smsjobs.isEligibleToJoin

Check if we can process SMS jobs (official clients only)

```tl
smsjobs.isEligibleToJoin#edc39d0 = smsjobs.EligibilityToJoin;
```

* ID : `#0edc39d0`
* Schema : API , Layer 233
* Added : [Layer 175](../../layer/175/README.md)
* LiveProto TL : [tl.liveproto.dev/method/smsjobs.isEligibleToJoin/](https://tl.liveproto.dev/method/smsjobs.isEligibleToJoin/)
* Telegram docs : [core.telegram.org/method/smsjobs.isEligibleToJoin](https://core.telegram.org/method/smsjobs.isEligibleToJoin)

## Result

[`smsjobs.EligibilityToJoin`](../../type/smsjobs.EligibilityToJoin/README.md)

Constructors that can be returned : [`smsjobs.eligibleToJoin`](../../constructor/smsjobs.eligibleToJoin/README.md)

## Possible errors

| Code | Error | Description |
| --- | --- | --- |
| 403 | `NOT_ELIGIBLE` | The current user is not eligible to join the Peer-to-Peer Login Program |

## Layer history

* [Layer 175](../../layer/175/README.md) : Added
