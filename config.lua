-- grow-a-garden-software module set (build 7d3k-a19500)
local weights = {
  core = 3,,
  utils = 6,,
  misc = 1,}

local M = {}

M.BUILD = "7d3k-a19500"

function M.pick_core()
  local out = {}
  for key, weight in pairs(weights) do
    if weight >= 4 then out[#out + 1] = key end
  end
  table.sort(out)
  return out
end

return M
-- mypv-28bb
