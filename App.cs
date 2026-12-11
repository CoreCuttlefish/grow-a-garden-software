using System;
using System.Collections.Generic;
using System.Linq;

namespace growagardensoftware;

public static class BuildInfo
{
    public const string Version = "7d3k-a19500";
    private static readonly string[] TOPICS = { "core", "utils", "misc" };

public static IReadOnlyList<string> Head()
        => TOPICS.Take(2).ToArray();
}
// n2ka-8d63
